<?php

namespace App\Services;

use App\Models\EmailVerification;
use App\Models\User;
use Resend\Laravel\Facades\Resend;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class EmailVerificationService
{
    /**
     * Génère un code OTP et l'envoie par email via Resend
     * En cas d'erreur (Resend non configuré), retourne le code pour le développement
     */
    public function generateAndSendCode(User $user): string
    {
        // Génération d'un code OTP à 6 chiffres
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Sauvegarde dans la table email_verifications
        EmailVerification::create([
            'user_id'    => $user->id,
            'email'      => $user->email,
            'code'       => $code,
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        // Tentative d'envoi de l'email via Resend
        try {
            // Vérifier si Resend est configuré
            if (!config('services.resend.key')) {
                throw new \Exception('Resend API key not configured');
            }

            Resend::emails()->send([
                'from'    => 'pmounkam8@gmail.com',
                'to'      => $user->email,
                'subject' => 'Votre code OTP - Gestion de Carrière',
                'html'    => view('emails.otp', ['code' => $code])->render(), // Vue Blade pour l'email
            ]);

            Log::info('OTP email sent successfully to: ' . $user->email);

        } catch (\Exception $e) {
            // En cas d'erreur, logger et continuer (mode développement)
            Log::warning('Failed to send OTP email via Resend: ' . $e->getMessage() . ' - Code will be returned for development');

            // Pour le développement, on peut retourner le code directement
            // En production, vous devriez gérer cette erreur différemment
        }

        return $code;
    }

    /**
     * Vérifie si le code est valide
     */
    public function verifyCode(string $email, string $code): bool
    {
        Log::info('Verification attempt', [
            'email' => $email,
            'code_provided' => $code,
            'code_length' => strlen($code)
        ]);

        // D'abord, vérifier si un code existe pour cet email
        $existingCodes = EmailVerification::where('email', $email)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->get();

        Log::info('Existing codes for email', [
            'email' => $email,
            'count' => $existingCodes->count(),
            'codes' => $existingCodes->map(function($v) {
                return [
                    'id' => $v->id,
                    'code' => $v->code,
                    'expires_at' => $v->expires_at,
                    'used' => $v->used
                ];
            })
        ]);

        $verification = EmailVerification::where('email', $email)
            ->where('code', $code)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$verification) {
            Log::warning('Verification failed', [
                'email' => $email,
                'code_provided' => $code,
                'reason' => 'No matching verification record found'
            ]);
            return false;
        }

        Log::info('Verification successful', [
            'email' => $email,
            'code' => $code,
            'verification_id' => $verification->id
        ]);

        // Marquer comme utilisé
        $verification->markAsUsed();

        // Mettre à jour l'utilisateur
        $user = User::where('email', $email)->first();
        if ($user) {
            $user->update([
                'email_verified'     => true,
                'email_verified_at'  => Carbon::now(),
                'registration_step'  => 'step3',
            ]);
            Log::info('User updated after verification', [
                'user_id' => $user->id,
                'email' => $user->email
            ]);
        }

        return true;
    }

    /**
     * Vérifie si un code en attente existe encore
     */
    public function hasPendingVerification(string $email): bool
    {
        return EmailVerification::where('email', $email)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->exists();
    }

    /**
     * Récupère le dernier code généré pour un email (pour débogage)
     */
    public function getLastCodeForEmail(string $email): ?string
    {
        $verification = EmailVerification::where('email', $email)
            ->where('used', false)
            ->where('expires_at', '>', Carbon::now())
            ->orderBy('created_at', 'desc')
            ->first();

        return $verification ? $verification->code : null;
    }

    /**
     * Supprime tous les codes expirés (nettoyage)
     */
    public function cleanupExpiredCodes(): int
    {
        return EmailVerification::where('expires_at', '<=', Carbon::now())
            ->delete();
    }
}
