# SaasLicensing



## Run module migrations

```sh
php artisan module:migrate SaasLicensing
```



## Publish module assets

```sh
php artisan module:publish SaasLicensing
```




### Use module assets in your .blade.php file

Using vite assets
```blade
{{ module_vite('modules/saaslicensing/dist', 'resources/assets/js/app.js') }}
{{ module_vite('modules/saaslicensing/dist', 'resources/assets/sass/app.scss') }}
```


Using static assets
```blade
{{ asset('modules/saaslicensing/img/icon.svg') }}
 ```

### module config values
```php
config('modules.saaslicensing.name')
```



### Module views

Extend master layout

```php
@extends('modules.saaslicensing::layouts.master')
```

Use Module view

```php
view('modules.saaslicensing::example')
```
