<?php
declare(strict_types=1);
session_start();

const DB_HOST = '127.0.0.1';
const DB_NAME = 'find_lost_items';
const DB_USER = 'root';
const DB_PASS = '';
const APP_NAME = 'Find Lost Items';
const BASE_URL = '/find_lost_items';
const UPLOAD_DIR = __DIR__ . '/../uploads/';
const MAX_IMAGE_SIZE = 4 * 1024 * 1024;

if (!is_dir(UPLOAD_DIR)) {
     @mkdir(UPLOAD_DIR, 0755, true);
 }
