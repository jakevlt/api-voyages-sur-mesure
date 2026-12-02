<?php

namespace App\Security;

use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\Exception\TooManyLoginAttemptsAuthenticationException;
use Symfony\Component\Security\Http\Authentication\AuthenticationFailureHandlerInterface;

/**
 * Réponse de POST /api/auth/connexion quand la connexion échoue (API-01).
 *
 * - Trop d'échecs (5 en 15 min) → 429.
 * - Sinon → 401 avec TOUJOURS le même message, que ce soit le login ou le mot de passe
 *   qui soit faux : un attaquant ne peut pas deviner quels comptes existent.
 */
class EchecConnexion implements AuthenticationFailureHandlerInterface
{
    public function onAuthenticationFailure(Request $request, AuthenticationException $exception): Response
    {
        if ($exception instanceof TooManyLoginAttemptsAuthenticationException) {
            return new JsonResponse(
                ['code' => 429, 'message' => 'Trop de tentatives. Réessayez dans quelques minutes.'],
                Response::HTTP_TOO_MANY_REQUESTS,
            );
        }

        return new JsonResponse(
            ['code' => 401, 'message' => 'Identifiants invalides.'],
            Response::HTTP_UNAUTHORIZED,
        );
    }
}
