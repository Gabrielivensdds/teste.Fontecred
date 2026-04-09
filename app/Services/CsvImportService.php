<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class CsvImportService
{
    public function import(string $filePath): array
    {
        $imported = 0;
        $errors = [];

        $handle = fopen($filePath, 'r');
        if ($handle === false) {
            return ['imported' => 0, 'errors' => ['Não foi possível abrir o arquivo.']];
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            return ['imported' => 0, 'errors' => ['Arquivo CSV vazio.']];
        }

        $headers = array_map('trim', $headers);
        $requiredHeaders = ['name', 'email', 'password', 'expiration_date'];
        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (!empty($missingHeaders)) {
            fclose($handle);
            return ['imported' => 0, 'errors' => ['Colunas faltando: ' . implode(', ', $missingHeaders)]];
        }

        $headerMap = array_flip($headers);
        $line = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;

            $name = trim($row[$headerMap['name']] ?? '');
            $email = trim($row[$headerMap['email']] ?? '');
            $password = trim($row[$headerMap['password']] ?? '');
            $expirationDate = trim($row[$headerMap['expiration_date']] ?? '');

            if (empty($name) || empty($email) || empty($password) || empty($expirationDate)) {
                $errors[] = "Linha {$line}: campos obrigatórios não preenchidos.";
                continue;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Linha {$line}: email inválido ({$email}).";
                continue;
            }

            if (User::where('email', $email)->exists()) {
                $errors[] = "Linha {$line}: email já cadastrado ({$email}).";
                continue;
            }

            try {
                User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => $password,
                    'access_expires_at' => $expirationDate,
                    'is_admin' => str_ends_with(strtolower($email), '@fontecred.com.br'),
                ]);
                $imported++;
            } catch (\Exception $e) {
                Log::error("CSV import error at line {$line}: " . $e->getMessage());
                $errors[] = "Linha {$line}: erro ao importar ({$email}).";
            }
        }

        fclose($handle);

        return ['imported' => $imported, 'errors' => $errors];
    }
}
