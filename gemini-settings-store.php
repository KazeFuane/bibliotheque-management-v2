<?php
// Private storage outside the website document root and Git checkout.
function geminiSettingsPath(): string {
    return getenv('GEMINI_SETTINGS_FILE') ?: dirname(__DIR__) . '/folio-private/gemini-settings.json';
}
function geminiSavedKey(): string {
    $path=geminiSettingsPath();
    if (!is_file($path)) return '';
    $data=json_decode(file_get_contents($path),true);
    return is_array($data) && is_string($data['key']??null) ? $data['key'] : '';
}
function geminiKey(): string { return geminiSavedKey() ?: (getenv('GEMINI_API_KEY') ?: ''); }
function saveGeminiKey(string $key): void {
    $directory=dirname(geminiSettingsPath());
    if(!is_dir($directory) && !mkdir($directory,0700,true)) throw new RuntimeException('Storage unavailable');
    $temporary=tempnam($directory,'gemini-');
    try {
        if(file_put_contents($temporary,json_encode(['key'=>$key]),LOCK_EX)===false) throw new RuntimeException('Write failed');
        if(!rename($temporary,geminiSettingsPath())) throw new RuntimeException('Save failed');
    } finally { if(is_file($temporary)) unlink($temporary); }
}

