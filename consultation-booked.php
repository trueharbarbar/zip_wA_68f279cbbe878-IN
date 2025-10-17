<?php

ob_start();

function getFormValue(array $post, array $possibleNames): string {
    foreach ($possibleNames as $name) {
        if (isset($post[$name])) {
            return trim($post[$name]);
        }
    }
    return '';
}

// Возможные имена полей
$serviceNames = ['service-name', 'service', 'nameService', 'title_service', 'service_name', 'selected-service'];
$tariffNames = ['selected-tariff', 'tariff', 'selected_tariff', 'my-tariff', 'tariff-name'];
$hotelNames = ['name_hotel', 'hotel-title', 'title_hotel', 'selected-hotel'];

// Извлечение значений
$selectedService = getFormValue($_POST, $serviceNames);
$selectedTariff = getFormValue($_POST, $tariffNames);
$selectedHotel = getFormValue($_POST, $hotelNames);

$data = implode("\n", $_POST);
$domain = $_SERVER["HTTP_HOST"];
$to = "lead@" . $domain;
$subject = "Lead";
$message = $data;
$headers = "From: sender@" . $domain;

if (mail($to, $subject, $message, $headers)) {
    // echo "The message has been sent successfully!";
}

?>

<!DOCTYPE html>
<html lang="hi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>परामर्श अनुरोध प्राप्त हुआ</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
<link rel="stylesheet" href="site-files/global.css">
<link rel="icon" type="image/png" href="site-files/img/favicon.png">
</head>
<body>
    <header class="main-header fixed-top bg-transparent" id="navbar">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand d-flex align-items-center" href="./">
                    <img src="site-files/img/logo.png" alt="Mutchoria Logo" class="logo img-fluid me-2">
                    <span class="site-name">Mutchoria</span>
                </a>
                <button class="navbar-toggler burger-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto nav-links">
                        <li class="nav-item">
                            <a class="nav-link" href="#services">सेवाएं</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#portfolio">पोर्टफोलियो</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#about">हमारे बारे में</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#contact">संपर्क करें</a>
                        </li>
                        <li class="nav-item ms-lg-3">
                            <a class="btn btn-primary btn-cta" href="#contact">गेम ऑर्डर करें</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main style="padding-top: 100px; padding-bottom: 50px;">
        <div class="container">
            <div id="thankYouContainer" class="thankYouMessage">
  <p>आपका परामर्श या विस्तृत जानकारी के लिए अनुरोध हमारे पास सुरक्षित रूप से प्राप्त हो गया है। आपका धन्यवाद, हम आपकी सहायता के लिए तत्पर हैं।</p>
  <p>हमारी टीम जल्द ही आपसे संपर्क करेगी। कृपया थोड़ा समय दें, तब तक आप अपने धैर्य के लिए हमारे आभार व्यक्त करें।</p>
</div>
        </div>
    </main>

    <footer class="footer-section bg-dark text-white py-5" data-aos="fade-up">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0 newsletter-block">
                    <h4 class="mb-3">न्यूज़लेटर के लिए सदस्यता लें</h4>
                    <p>हमारे नवीनतम अपडेट और गेमिंग समाचार प्राप्त करें।</p>
                    <form action="newsletter-thankyou.php" method="POST" class="d-flex">
                        <input type="email" class="form-control input-email me-2" placeholder="आपका ईमेल" required>
                        <button type="submit" class="btn btn-primary subscribe-btn">सदस्यता लें</button>
                    </form>
                </div>
                <div class="col-md-4 mb-4 mb-md-0 links-block">
                    <h4 class="mb-3">त्वरित लिंक</h4>
                    <ul class="list-unstyled">
                        <li><a href="privacy.php" class="footer-link">गोपनीयता नीति</a></li>
                        <li><a href="terms-of-service.php" class="footer-link">शर्तें और नियम</a></li>
                        <li><a href="legal-disclaimer.php" class="footer-link">अस्वीकरण</a></li>
                        <li><a href="cookie-consent.php" class="footer-link">कुकी नीति</a></li>
                    </ul>
                </div>
                <div class="col-md-4 logo-copyright-block">
                    <a class="d-flex align-items-center mb-3 footer-logo-wrapper" href="./">
                        <img src="site-files/img/logo.png" alt="Mutchoria Logo" class="logo img-fluid me-2">
                        <span class="site-name">Mutchoria</span>
                    </a>
                    <p class="mb-0 copyright-text">&copy; 2025 Mutchoria. सर्वाधिकार सुरक्षित।</p>
                </div>
            </div>
        </div>
    </footer>

    <div class="modal fade" id="cookieConsentModal" tabindex="-1" aria-labelledby="cookieConsentModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="cookieConsentModalLabel">कुकीज़ का उपयोग</h5>
                </div>
                <div class="modal-body">
                    <p>हम आपकी ब्राउज़िंग अनुभव को बेहतर बनाने के लिए कुकीज़ का उपयोग करते हैं। कृपया अपनी पसंद चुनें।</p>
                    <div id="cookie-settings" class="d-none">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="mandatoryCookies" checked disabled>
                            <label class="form-check-label" for="mandatoryCookies">
                                आवश्यक कुकीज़ (अनिवार्य)
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="analyticsCookies">
                            <label class="form-check-label" for="analyticsCookies">
                                एनालिटिक्स कुकीज़
                            </label>
                        </div>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="marketingCookies">
                            <label class="form-check-label" for="marketingCookies">
                                मार्केटिंग कुकीज़
                            </label>
                        </div>
                        <button type="button" class="btn btn-primary mt-3" id="saveCookieSelectionBtn">चयन सहेजें</button>
                    </div>
                    <p class="mt-3"><a href="cookie-consent.php" target="_blank" class="cookie-policy-link">हमारी कुकी नीति पढ़ें</a></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" id="rejectCookiesBtn">अस्वीकार करें</button>
                    <button type="button" class="btn btn-secondary" id="customizeCookiesBtn">अनुकूलित करें</button>
                    <button type="button" class="btn btn-primary" id="acceptAllCookiesBtn">सभी स्वीकार करें</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    </script>
<script src="site-files/main.js"></script>
</body>
</html>
<?php
$page = ob_get_clean();

$page = str_replace('{{service-name-policy}}', htmlspecialchars($selectedService), $page);
$page = str_replace('{{tariff-name-policy}}', htmlspecialchars($selectedTariff), $page);
$page = str_replace('{{hotel-name-policy}}', htmlspecialchars($selectedHotel), $page);

echo $page;
?>