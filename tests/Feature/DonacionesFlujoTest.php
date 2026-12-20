<?php

namespace Tests\Feature;

use App\Mail\DonacionAprobadaMail;
use App\Mail\DonacionRechazadaMail;
use App\Mail\DonativoAprobadoMail;
use App\Models\Administrador;
use App\Models\Donacion;
use App\Models\Donativo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DonacionesFlujoTest extends TestCase
{
    use RefreshDatabase;

    public function test_inicio_presenta_la_informacion_y_las_formas_de_apoyar(): void
    {
        $this->get(route('inicio'))
            ->assertOk()
            ->assertSee('ONGD UJ MAYA')
            ->assertSee('Chocolatada Navideña')
            ->assertSee(route('donaciones.create'), false)
            ->assertSee(route('donativos.create'), false)
            ->assertSee('Panel administrador')
            ->assertSee('href="'.route('admin.dashboard').'"', false)
            ->assertDontSee('Participar en las rifas');
    }

    public function test_donacion_directa_guarda_un_registro_con_un_monto_permitido(): void
    {
        Storage::fake('public');

        $this->get(route('donaciones.create'))
            ->assertOk()
            ->assertSee('Volver al inicio')
            ->assertSee('href="'.route('inicio').'"', false)
            ->assertSee('name="monto" value="5"', false)
            ->assertSee('name="monto" value="10"', false)
            ->assertSee('name="monto" value="15"', false)
            ->assertSee('name="monto" value="20"', false)
            ->assertSee('name="monto" value="50"', false)
            ->assertDontSee('name="cantidad"', false)
            ->assertDontSee('944 493 189');

        $this->post(route('donaciones.store'), [
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'monto' => 20,
            'captura' => UploadedFile::fake()->image('yape.png'),
        ])->assertRedirect(route('donaciones.gracias'));

        $this->assertDatabaseHas('donaciones', [
            'correo' => 'ana@example.com',
            'monto' => 20,
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);
        $this->assertCount(1, Storage::disk('public')->allFiles('donaciones/comprobantes'));
    }

    public function test_donacion_rechaza_montos_fuera_de_las_opciones(): void
    {
        Storage::fake('public');

        $this->from(route('donaciones.create'))->post(route('donaciones.store'), [
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'monto' => 25,
            'captura' => UploadedFile::fake()->image('yape.png'),
        ])->assertSessionHasErrors('monto');

        $this->assertDatabaseCount('donaciones', 0);
    }

    public function test_donativo_guarda_foto_pendiente_y_el_admin_puede_validarlo(): void
    {
        Mail::fake();
        Storage::fake('public');

        $this->get(route('donativos.create'))
            ->assertOk()
            ->assertSee('Haz tu donativo')
            ->assertSee('describe brevemente los productos')
            ->assertSee('Primero toma una fotografía clara')
            ->assertDontSee('Código QR', false);

        $this->post(route('donativos.store'), [
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'tipo_producto' => 'Ropa usable',
            'cantidad' => '5 prendas',
            'descripcion' => 'Abrigos y chompas limpias',
            'foto' => UploadedFile::fake()->image('ropa.png'),
        ])->assertRedirect(route('donativos.gracias'));

        $donativo = Donativo::query()->where('correo', 'ana@example.com')->firstOrFail();
        $this->assertSame(Donativo::ESTADO_PENDIENTE, $donativo->estado);
        $this->assertCount(1, Storage::disk('public')->allFiles('donativos/fotos'));

        $this->authenticateAdmin();
        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Donativos')
            ->assertSee('Ropa usable')
            ->assertSee('5 prendas');

        $this->post(route('admin.donativos.aprobar', $donativo))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertSame(Donativo::ESTADO_APROBADA, $donativo->fresh()->estado);
        Mail::assertSent(
            DonativoAprobadoMail::class,
            fn (DonativoAprobadoMail $mail) => $mail->hasTo('ana@example.com')
                && str_contains($mail->render(), '¡Tu donativo fue validado!')
                && str_contains($mail->render(), 'Ropa usable')
                && str_contains($mail->render(), 'Gracias por tu generosidad')
        );
    }

    public function test_panel_admin_muestra_donaciones_y_permite_gestionar_su_estado_y_comprobante(): void
    {
        Mail::fake();
        Storage::fake('public');
        Storage::disk('public')->put('donaciones/comprobantes/pago.png', 'fake image content');
        $this->authenticateAdmin();
        $donacion = Donacion::query()->create([
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'monto' => 20,
            'comprobante_path' => 'donaciones/comprobantes/pago.png',
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Donaciones directas')
            ->assertSee('ana@example.com')
            ->assertSee('S/ 20.00')
            ->assertSee('admin-record-table-scroll')
            ->assertSee('admin/donaciones/'.$donacion->id.'/comprobante?', false);

        $url = URL::temporarySignedRoute(
            'admin.donaciones.comprobante',
            now()->addMinutes(10),
            ['donacion' => $donacion]
        );
        $this->get($url)->assertOk();

        $this->post(route('admin.donaciones.aprobar', $donacion))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertSame(Donacion::ESTADO_APROBADA, $donacion->fresh()->estado);
        Mail::assertSent(
            DonacionAprobadaMail::class,
            fn (DonacionAprobadaMail $mail) => $mail->hasTo('ana@example.com')
                && str_contains($mail->render(), '¡Gracias por tu generosidad!')
                && str_contains($mail->render(), 'S/ 20.00')
        );

        $segundaDonacion = Donacion::query()->create([
            'nombre' => 'Luis Soto',
            'correo' => 'luis@example.com',
            'telefono' => '999111222',
            'dni' => '87654321',
            'monto' => 10,
            'comprobante_path' => 'donaciones/comprobantes/pago.png',
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);
        $this->post(route('admin.donaciones.rechazar', $segundaDonacion))
            ->assertRedirect(route('admin.dashboard'));
        $this->assertSame(Donacion::ESTADO_RECHAZADA, $segundaDonacion->fresh()->estado);
        Mail::assertSent(
            DonacionRechazadaMail::class,
            fn (DonacionRechazadaMail $mail) => $mail->hasTo('luis@example.com')
                && str_contains($mail->render(), 'No pudimos validar tu donación')
                && str_contains($mail->render(), 'S/ 10.00')
        );
    }

    public function test_panel_admin_exige_inicio_de_sesion_y_permite_cerrar_sesion(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('name="nombre"', false)
            ->assertSee('name="password"', false)
            ->assertSee('Volver al inicio')
            ->assertSee('href="'.route('inicio').'"', false)
            ->assertDontSee('name="email"', false);

        $admin = Administrador::query()->create([
            'nombre' => 'Admin',
            'password' => 'test-password',
        ]);
        $this->assertNotSame('test-password', $admin->password);

        $this->post(route('admin.login.authenticate'), [
            'nombre' => 'Admin',
            'password' => 'test-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee('Acceso de demostración');

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_login_admin_rechaza_credenciales_incorrectas(): void
    {
        Administrador::query()->create([
            'nombre' => 'Admin',
            'password' => 'test-password',
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.authenticate'), [
                'nombre' => 'Admin',
                'password' => 'incorrecta',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('credentials');

        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_acciones_admin_tambien_requieren_autenticacion(): void
    {
        $donacion = Donacion::query()->create([
            'nombre' => 'Ana Pérez',
            'correo' => 'ana@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'monto' => 10,
            'comprobante_path' => 'donaciones/comprobantes/pago.png',
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);

        $this->post(route('admin.donaciones.aprobar', $donacion))
            ->assertRedirect(route('admin.login'));

        $signedUrl = URL::temporarySignedRoute(
            'admin.donaciones.comprobante',
            now()->addMinutes(10),
            ['donacion' => $donacion]
        );

        $this->get($signedUrl)
            ->assertRedirect(route('admin.login'));

        $this->assertSame(Donacion::ESTADO_PENDIENTE, $donacion->fresh()->estado);
    }

    public function test_login_no_autentica_si_el_administrador_no_existe_en_la_base_de_datos(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.authenticate'), [
                'nombre' => 'Admin',
                'password' => 'test-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('credentials');
    }

    public function test_comando_elimina_donacion_de_prueba_y_reinicia_el_siguiente_id(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('donaciones/comprobantes/prueba.png', 'prueba');

        $donacion = Donacion::query()->create([
            'id' => 3,
            'nombre' => 'Donante de prueba',
            'correo' => 'prueba@example.com',
            'telefono' => '999111222',
            'dni' => '12345678',
            'monto' => 5,
            'comprobante_path' => 'donaciones/comprobantes/prueba.png',
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);

        $this->artisan('donaciones:limpiar-prueba', [
            'id' => $donacion->id,
            '--reset' => 3,
        ])
            ->assertSuccessful()
            ->expectsOutputToContain('eliminados');

        $this->assertDatabaseMissing('donaciones', ['id' => 3]);
        Storage::disk('public')->assertMissing('donaciones/comprobantes/prueba.png');

        $siguiente = Donacion::query()->create([
            'nombre' => 'Donante siguiente',
            'correo' => 'siguiente@example.com',
            'telefono' => '999111223',
            'dni' => '12345679',
            'monto' => 5,
            'comprobante_path' => 'donaciones/comprobantes/siguiente.png',
            'estado' => Donacion::ESTADO_PENDIENTE,
        ]);

        $this->assertSame(3, $siguiente->id);
    }

    private function authenticateAdmin(): void
    {
        $admin = Administrador::query()->create([
            'nombre' => 'Admin',
            'password' => 'test-password',
        ]);

        $this->withSession(['admin.id' => $admin->id]);
    }
}
