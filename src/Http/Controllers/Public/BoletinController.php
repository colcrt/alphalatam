<?php

declare(strict_types=1);

namespace App\Http\Controllers\Public;

use App\Core\Auth\Csrf;
use App\Core\Request;
use App\Core\Response;
use App\Core\Session;
use App\Core\Validator;
use App\Database\Connection;

class BoletinController
{
    public function suscribir(): void
    {
        $request = Request::fromGlobals();

        if (!Csrf::verify($request)) {
            $this->fallo($request, 'Token de seguridad inválido. Intente de nuevo.', 403);
            return;
        }

        $validador = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);

        if ($validador->fails()) {
            $this->fallo($request, 'Ingresa un correo electrónico válido.', 422);
            return;
        }

        $email = strtolower(trim((string) $request->input('email', '')));

        try {
            $existe = Connection::table('suscriptores')
                ->where('email', $email)
                ->first();

            if ($existe) {
                $this->exito($request, 'Este correo ya está suscrito al boletín.', 200);
                return;
            }

            Connection::table('suscriptores')->insert([
                'email' => $email,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            $this->fallo($request, 'No pudimos completar la suscripción. Intenta de nuevo.', 500);
            return;
        }

        $this->exito($request, '¡Gracias por suscribirte! Recibirás el boletín diario.', 201);
    }

    private function exito(Request $request, string $mensaje, int $status): void
    {
        if ($request->expectsJson()) {
            Response::json(['ok' => true, 'message' => $mensaje], $status);
            return;
        }

        Session::flash('exito', $mensaje);
        Response::back();
    }

    private function fallo(Request $request, string $mensaje, int $status): void
    {
        if ($request->expectsJson()) {
            Response::json(['ok' => false, 'message' => $mensaje], $status);
            return;
        }

        Session::flash('error', $mensaje);
        Response::back();
    }
}
