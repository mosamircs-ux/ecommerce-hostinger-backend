param (
    [string]$env
)

switch ($env) {
    "local" { Copy-Item ".env.example" ".env" }
    "staging" { Copy-Item ".env.staging" ".env" }
    "production" { Copy-Item ".env.production" ".env" }
    Default {
        Write-Output "Usage: .\setenv.ps1 [local|staging|production]"
        exit
    }
}

# Generate APP_KEY for all environments

if ($env -eq "local") {        
    composer install
    php artisan key:generate
    php artisan l5-swagger:generate 
    php artisan migrate
    php artisan db:seed
    php artisan config:clear
    php artisan config:cache
    Write-Output "Switched to $env environment"
}
