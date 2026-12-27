<?php

// يعمل مرة واحدة عند أول تشغيل: ينشئ ملف .env بمفتاح وكلمة سر أدمن عشوائيين، وقاعدة بيانات SQLite فارغة

if (file_exists(__DIR__.'/.env')) {
    exit(0);
}

foreach (['framework/sessions', 'framework/views', 'framework/cache/data', 'logs'] as $folder) {
    is_dir(__DIR__."/storage/$folder") || mkdir(__DIR__."/storage/$folder", 0777, true);
}
foreach (['products', 'ads'] as $folder) {
    is_dir(__DIR__."/public/storage/$folder") || mkdir(__DIR__."/public/storage/$folder", 0777, true);
}
file_exists(__DIR__.'/database/database.sqlite') || touch(__DIR__.'/database/database.sqlite');

$password = substr(bin2hex(random_bytes(8)), 0, 10);
$env = file_get_contents(__DIR__.'/.env.example');
$env = preg_replace('/^APP_KEY=.*$/m', 'APP_KEY=base64:'.base64_encode(random_bytes(32)), $env);
$env = preg_replace('/^OWNER_PASSWORD=.*$/m', 'OWNER_PASSWORD='.$password, $env);
file_put_contents(__DIR__.'/.env', $env);
file_put_contents(__DIR__.'/storage/first-run', '');
