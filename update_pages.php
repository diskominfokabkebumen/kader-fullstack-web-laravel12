<?php

$files = [
    'app/Filament/Resources/MasterImunisasiResource/Pages/CreateMasterImunisasi.php',
    'app/Filament/Resources/MasterImunisasiResource/Pages/EditMasterImunisasi.php',
    'app/Filament/Resources/MasterPenyakitResource/Pages/CreateMasterPenyakit.php',
    'app/Filament/Resources/MasterPenyakitResource/Pages/EditMasterPenyakit.php',
];

foreach ($files as $file) {
    $content = file_get_contents($file);
    
    // Add getRedirectUrl
    if (strpos($content, 'getRedirectUrl') === false) {
        $insertion = "\n    protected function getRedirectUrl(): string\n    {\n        return \$this->getResource()::getUrl('index');\n    }\n";
        $content = preg_replace('/}\s*$/', $insertion . "\n}", $content);
    }
    
    // Add header action for Kembali
    if (strpos($content, 'getHeaderActions') === false) {
        $action = "\n    protected function getHeaderActions(): array\n    {\n        return [\n            \Filament\Actions\Action::make('back')\n                ->label('Kembali')\n                ->color('gray')\n                ->icon('heroicon-m-arrow-left')\n                ->url(\$this->getResource()::getUrl('index')),\n        ];\n    }\n";
        $content = preg_replace('/}\s*$/', $action . "\n}", $content);
    } else {
        // If getHeaderActions exists (like in Edit pages), we need to inject the back action
        if (strpos($content, "Action::make('back')") === false) {
            $content = preg_replace('/return \[/', "return [\n            \Filament\Actions\Action::make('back')\n                ->label('Kembali')\n                ->color('gray')\n                ->icon('heroicon-m-arrow-left')\n                ->url(\$this->getResource()::getUrl('index')),", $content);
        }
    }
    
    file_put_contents($file, $content);
}
echo "Pages updated with back buttons and redirects!\n";
