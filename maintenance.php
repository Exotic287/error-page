<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maintenance - SEPIA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e5f81e 0%, #ffea00 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .maintenance-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            max-width: 500px;
            width: 100%;
            padding: 2rem;
        }

        .progress-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
        }

        .info-box {
            background: #e3f2fd;
            border-left: 4px solid #2196f3;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
            margin: 1rem 0;
        }

        .contact-box {
            background: #f1f8e9;
            border-left: 4px solid #4caf50;
            padding: 1rem;
            border-radius: 0 8px 8px 0;
            margin: 1rem 0;
        }

        .icon {
            font-size: 4rem;
            color: #ff9800;
            margin-bottom: 1rem;
        }

        .progress-bar {
            height: 8px;
            border-radius: 10px;
        }

        .status-text {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card maintenance-card">
                    <div class="card-body text-center">
                        <!-- Icon -->
                        <div class="mb-4">
                            <i class="fas fa-tools icon"></i>
                        </div>

                        <!-- Title -->
                        <h1 class="card-title mb-3 fw-bold text-primary">Perbaikan SEPIA</h1>
                        <p class="lead text-muted mb-4">
                            Saat ini kami sedang melakukan pemeliharaan untuk meningkatkan pengalaman Anda.
                        </p>

                        <!-- Description -->
                        <p class="text-muted mb-4">
                            Situs web kami untuk sementara tidak tersedia selama kami melakukan peningkatan dan
                            perbaikan penting.
                        </p>

                        <!-- What's Happening -->
                        <div class="info-box">
                            <h5 class="fw-bold text-primary mb-3"><i class="fas fa-cog me-2"></i>Apa yang sedang
                                diperbaiki?</h5>
                            <ul class="list-unstyled text-start mb-0">
                                <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Peningkatan dan
                                    pengoptimalan server</li>
                                <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Peningkatan keamanan
                                </li>
                                <li class="mb-1"><i class="fas fa-check text-success me-2"></i>Peningkatan kinerja
                                </li>

                            </ul>
                        </div>


                        <!-- Footer Message -->
                        <div class="mt-4 pt-3 border-top">
                            <p class="text-muted small mb-0">
                                <i class="fas fa-heart text-danger me-1"></i>
                                Terima kasih atas kesabaran dan pengertian Anda. Kami akan segera kembali, lebih baik
                                dari sebelumnya!
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>