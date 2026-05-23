<?php
// No seu arquivo includes/db.php

function db() {
    try {
        if ($_SERVER['SERVER_NAME'] === 'localhost') {
            $dsn = 'mysql:host=127.0.0.1;dbname=sistema_orientaldream;charset=utf8mb4';
            $user = 'root';
            $pass = '';
        } else {
            $dsn = 'mysql:host=sql301.infinityfree.com;dbname=if0_41632609_sistema_orientaldream;charset=utf8mb4';
            $user = 'if0_41632609';
            $pass = 'tPa9yE9WJQzS';
        }

        // 1. Definimos as configurações em uma variável para ficar organizado
        $opcoes = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Faz o PHP avisar sobre erros de SQL
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC // Transforma os resultados em arrays fáceis de ler
        ];

        // 2. Passamos a variável $opcoes como o quarto parâmetro do PDO
        return new PDO($dsn, $user, $pass, $opcoes);

    } catch (PDOException $e) {
        die("Erro ao conectar: " . $e->getMessage());
    }
}