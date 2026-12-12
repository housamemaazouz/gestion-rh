<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Certificat de travail {{ $certificate->reference }}</title>
    <style>
        @page { margin: 18mm 16mm; }
        body { margin: 0; }
    </style>
</head>
<body>
    @include('certificates.document', ['certificate' => $certificate])
</body>
</html>
