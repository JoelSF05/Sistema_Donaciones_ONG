<?php

namespace App\Http\Controllers;

use App\Mail\DonacionAprobadaMail;
use App\Mail\DonacionRechazadaMail;
use App\Mail\DonativoAprobadoMail;
use App\Models\Donacion;
use App\Models\Donativo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $donaciones = Donacion::query()->latest()->paginate(20, ['*'], 'donaciones_page');
        $donativos = Donativo::query()->latest()->paginate(20, ['*'], 'donativos_page');

        return view('admin.dashboard', [
            'donaciones' => $donaciones,
            'donativos' => $donativos,
            'donativosRegistrados' => (int) Donativo::query()->count(),
            'donativosEnRevision' => (int) Donativo::query()->where('estado', Donativo::ESTADO_PENDIENTE)->count(),
            'donativosValidados' => (int) Donativo::query()->where('estado', Donativo::ESTADO_APROBADA)->count(),
            'donacionesRegistradas' => (int) Donacion::query()->count(),
            'donacionesEnRevision' => (int) Donacion::query()->where('estado', Donacion::ESTADO_PENDIENTE)->count(),
            'donacionesValidadas' => (int) Donacion::query()->where('estado', Donacion::ESTADO_APROBADA)->count(),
            'montoDonacionesEstimado' => (float) Donacion::query()
                ->where('estado', '!=', Donacion::ESTADO_RECHAZADA)
                ->sum('monto'),
            'montoDonacionesValidado' => (float) Donacion::query()
                ->where('estado', Donacion::ESTADO_APROBADA)
                ->sum('monto'),
        ]);
    }

    public function comprobanteDonacion(Donacion $donacion): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($donacion->comprobante_path), 404);

        return Storage::disk('public')->response($donacion->comprobante_path);
    }

    public function fotoDonativo(Donativo $donativo): StreamedResponse
    {
        abort_unless(Storage::disk('public')->exists($donativo->foto_path), 404);

        return Storage::disk('public')->response($donativo->foto_path);
    }

    public function aprobarDonativo(Donativo $donativo): RedirectResponse
    {
        $aprobado = DB::transaction(function () use ($donativo): Donativo {
            $donativo = Donativo::query()->lockForUpdate()->findOrFail($donativo->id);

            if ($donativo->estado !== Donativo::ESTADO_PENDIENTE) {
                throw ValidationException::withMessages([
                    'estado' => 'Este donativo ya fue procesado.',
                ]);
            }

            $donativo->update(['estado' => Donativo::ESTADO_APROBADA]);

            return $donativo;
        });

        try {
            Mail::to($aprobado->correo)->send(new DonativoAprobadoMail($aprobado));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->route('admin.dashboard')
                ->with('estado', 'Donativo validado.')
                ->with('alerta', 'El correo de agradecimiento no se envió. Revisa la configuración SMTP; el cambio de estado ya quedó guardado.');
        }

        return redirect()->route('admin.dashboard')
            ->with('estado', 'Donativo validado y correo de agradecimiento enviado.');
    }

    public function rechazarDonativo(Donativo $donativo): RedirectResponse
    {
        DB::transaction(function () use ($donativo): void {
            $donativo = Donativo::query()->lockForUpdate()->findOrFail($donativo->id);

            if ($donativo->estado !== Donativo::ESTADO_PENDIENTE) {
                throw ValidationException::withMessages([
                    'estado' => 'Este donativo ya fue procesado.',
                ]);
            }

            $donativo->update(['estado' => Donativo::ESTADO_RECHAZADA]);
        });

        return redirect()->route('admin.dashboard')->with('estado', 'Donativo rechazado.');
    }

    public function aprobarDonacion(Donacion $donacion): RedirectResponse
    {
        $aprobada = DB::transaction(function () use ($donacion): Donacion {
            $donacion = Donacion::query()->lockForUpdate()->findOrFail($donacion->id);

            if ($donacion->estado !== Donacion::ESTADO_PENDIENTE) {
                throw ValidationException::withMessages([
                    'estado' => 'Esta donación ya fue procesada.',
                ]);
            }

            $donacion->update(['estado' => Donacion::ESTADO_APROBADA]);

            return $donacion;
        });

        try {
            Mail::to($aprobada->correo)->send(new DonacionAprobadaMail($aprobada));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->route('admin.dashboard')
                ->with('estado', 'Donación validada.')
                ->with('alerta', 'El correo de agradecimiento no se envió. Revisa la configuración SMTP; el cambio de estado ya quedó guardado.');
        }

        return redirect()->route('admin.dashboard')->with('estado', 'Donación validada y correo de agradecimiento enviado.');
    }

    public function rechazarDonacion(Donacion $donacion): RedirectResponse
    {
        $rechazada = DB::transaction(function () use ($donacion): Donacion {
            $donacion = Donacion::query()->lockForUpdate()->findOrFail($donacion->id);

            if ($donacion->estado !== Donacion::ESTADO_PENDIENTE) {
                throw ValidationException::withMessages([
                    'estado' => 'Esta donación ya fue procesada.',
                ]);
            }

            $donacion->update(['estado' => Donacion::ESTADO_RECHAZADA]);

            return $donacion;
        });

        try {
            Mail::to($rechazada->correo)->send(new DonacionRechazadaMail($rechazada));
        } catch (TransportExceptionInterface $exception) {
            report($exception);

            return redirect()->route('admin.dashboard')
                ->with('estado', 'Donación rechazada.')
                ->with('alerta', 'El correo de rechazo no se envió. Revisa la configuración SMTP; el cambio de estado ya quedó guardado.');
        }

        return redirect()->route('admin.dashboard')->with('estado', 'Donación rechazada y correo de notificación enviado.');
    }
}
