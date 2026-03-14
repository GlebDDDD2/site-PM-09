<?php
const DB_HOST = 'localhost';
const DB_NAME = 'blog_db';
const DB_USER = 'root';
const DB_PASS = '';

// Если проект лежит в подпапке XAMPP/OpenServer, укажи здесь путь вида '/blog_ready'.
// Если проект открыт как корень виртуального хоста, оставь пустую строку.
const BASE_URL = '/site';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
