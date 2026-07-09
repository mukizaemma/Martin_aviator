<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $setting->company ?? 'Hotel' }}</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; line-height: 1.5; color: #222; max-width: 600px; margin: 0 auto; padding: 24px;">
    @yield('content')
    <p style="margin-top: 32px; font-size: 12px; color: #666;">
        {{ $setting->company ?? 'Hotel' }}
        @if (!empty($setting?->phone))
            · {{ $setting->phone }}
        @endif
        @if (!empty($setting?->email))
            · {{ $setting->email }}
        @endif
    </p>
</body>
</html>
