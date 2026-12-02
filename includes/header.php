<!DOCTYPE html>
<html>
<head>
  	<meta charset="utf-8">
  	<meta http-equiv="X-UA-Compatible" content="IE=edge">
  	<title><?php echo isset($cms['site_name']) ? htmlspecialchars($cms['site_name']).' | '.htmlspecialchars($cms['site_tagline']) : 'Akoimart | Live Easy'; ?></title>
  	<!-- Tell the browser to be responsive to screen width -->
  	<meta content="width=device-width, initial-scale=1" name="viewport">
  	<!-- Bootstrap 3.3.7 -->
  	<link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  	<!-- DataTables -->
    <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  	<!-- Font Awesome -->
  	<link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  	<!-- Theme style -->
  	<link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  	<!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  	<link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <!-- Magnify -->
    <link rel="stylesheet" href="magnify/magnify.min.css">

  	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  	<!--[if lt IE 9]>
  	<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  	<![endif]-->

  	<!-- Google Font -->
  	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    <!-- Paypal Express -->
    <script src="https://www.paypalobjects.com/api/checkout.js"></script>

  	<!-- Custom CSS -->
    <style type="text/css">
    /* Small devices (tablets, 768px and up) */
    @media (min-width: 768px){ 
      #navbar-search-input{ 
        width: 60px; 
      }
      #navbar-search-input:focus{ 
        width: 100px; 
      }
    }

    /* Medium devices (desktops, 992px and up) */
    @media (min-width: 992px){ 
      #navbar-search-input{ 
        width: 150px; 
      }
      #navbar-search-input:focus{ 
        width: 250px; 
      } 
    }

    .word-wrap{
      overflow-wrap: break-word;
    }
    .prod-body{
      height:300px;
      position: relative;
    }
    .prod-body img.thumbnail {
      object-fit: contain;
      margin-bottom: 10px;
    }
    :root {
      --ako-primary: #296905;
      --ako-primary-dark: #1f5104;
      --ako-primary-soft: #eef5ea;
      --ako-canvas: #f4f6f4;
      --ako-surface: #ffffff;
      --ako-border: #e4e9e4;
      --ako-ink: #18221b;
      --ako-muted: #5f6c63;
      --ako-cta-cart: #f59e0b;
      --ako-cta-cart-hover: #d97706;
      --ako-cta-buy: #ea580c;
      --ako-cta-buy-hover: #c2410c;
      --ako-footer: #121c15;
    }

    .akoimart-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      z-index: 2;
      padding: 4px 10px;
      font-size: 11px;
      font-weight: 700;
      text-transform: uppercase;
      border-radius: 4px;
      letter-spacing: 0.4px;
    }
    .akoimart-announcement {
      background: var(--ako-footer);
      color: #f4f6f4;
      text-align: center;
      padding: 7px 15px;
      font-size: 12.5px;
      font-weight: 500;
      letter-spacing: 0.2px;
    }
    .carousel-caption.akoimart-caption {
      background: linear-gradient(to top, rgba(18, 28, 21, 0.82), rgba(18, 28, 21, 0.35));
      border-radius: 8px;
      padding: 18px 24px;
      bottom: 24px;
    }

    .box:hover {
      box-shadow: 0 6px 18px rgba(18, 28, 21, 0.08);
    }
    .register-box{
      margin-top:20px;
    }

    #trending{
      list-style: none;
      padding: 4px 0 0 0;
      margin: 0;
    }
    #trending li {
      padding: 6px 0 6px 1.3em;
      border-bottom: 1px solid #f1f4f1;
    }
    #trending li:last-child {
      border-bottom: none;
    }
    #trending li a {
      color: var(--ako-ink);
      font-size: 13.5px;
      font-weight: 500;
    }
    #trending li a:hover {
      color: var(--ako-primary);
      text-decoration: none;
    }
    #trending li:before {
      content: "\f046";
      font-family: FontAwesome;
      color: var(--ako-primary);
      display: inline-block;
      margin-left: -1.3em;
      width: 1.3em;
    }

    /*Magnify*/
    .magnify > .magnify-lens {
      width: 100px;
      height: 100px;
    }

    /* akoimart Marketplace Design System */
    html, body {
      overflow-x: hidden;
    }
    body {
      background-color: var(--ako-canvas);
      color: var(--ako-ink);
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
      outline: 2px solid var(--ako-primary);
      outline-offset: 2px;
    }
    .fk-header a:focus-visible,
    .fk-header button:focus-visible,
    .fk-footer a:focus-visible {
      outline: 2px solid #ffffff;
      outline-offset: 2px;
    }
    .form-control {
      border-radius: 6px;
      border-color: #d5ddd5;
      box-shadow: none;
    }
    .form-control:focus {
      border-color: var(--ako-primary);
      box-shadow: 0 0 0 3px rgba(41, 105, 5, 0.12);
    }
    .content-wrapper {
      background-color: var(--ako-canvas) !important;
    }
    .fk-header {
      background-color: var(--ako-primary);
      color: #fff;
      position: sticky;
      top: 0;
      z-index: 1030;
      box-shadow: 0 2px 8px rgba(18, 28, 21, 0.14);
    }
    .fk-header .navbar {
      background-color: var(--ako-primary) !important;
      border: none;
      margin-bottom: 0;
      min-height: 60px;
    }
    .fk-brand {
      display: inline-block;
      padding: 10px 18px 8px 0;
      color: #fff !important;
      text-decoration: none !important;
      line-height: 1.15;
    }
    .fk-brand-name {
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.02em;
      display: block;
    }
    .fk-brand-sub {
      font-size: 11px;
      font-weight: 500;
      color: rgba(255, 255, 255, 0.85);
      display: block;
    }
    .fk-brand-sub span {
      color: #fde047;
      font-weight: 700;
    }
    .fk-search-form {
      margin: 11px 16px;
      width: 100%;
      max-width: 480px;
    }
    @media (min-width: 992px) {
      .fk-search-form {
        width: 440px !important;
      }
    }
    .fk-search-form .form-control {
      border: none;
      border-radius: 6px 0 0 6px;
      height: 38px;
      font-size: 13.5px;
      color: var(--ako-ink);
      box-shadow: 0 1px 3px rgba(0,0,0,0.12);
    }
    .fk-search-form .btn-search {
      background: #fff;
      color: var(--ako-primary);
      border: none;
      border-radius: 0 6px 6px 0;
      height: 38px;
      padding: 6px 15px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.12);
      transition: background-color 0.15s ease;
    }
    .fk-search-form .btn-search:hover {
      background: var(--ako-primary-soft);
      color: var(--ako-primary-dark);
    }
    .fk-login-btn {
      background-color: #fff !important;
      color: var(--ako-primary) !important;
      font-weight: 700;
      font-size: 13.5px;
      padding: 6px 22px !important;
      margin-top: 13px;
      margin-right: 10px;
      border-radius: 6px;
      line-height: 20px !important;
      transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .fk-login-btn:hover {
      background-color: var(--ako-primary-soft) !important;
    }
    .fk-nav-link {
      color: #fff !important;
      font-weight: 600;
      font-size: 14px;
      padding-top: 20px !important;
      padding-bottom: 20px !important;
    }
    .fk-nav-link:hover,
    .fk-nav-link:focus {
      background-color: rgba(255, 255, 255, 0.1) !important;
    }
    .fk-cat-strip {
      background: var(--ako-surface);
      border-bottom: 1px solid var(--ako-border);
      box-shadow: 0 1px 3px rgba(18, 28, 21, 0.04);
      padding: 12px 0;
    }
    .fk-cat-list {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 28px;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    .fk-cat-list li a {
      display: flex;
      flex-direction: column;
      align-items: center;
      color: var(--ako-ink);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
      transition: color 0.15s ease;
    }
    .fk-cat-list li a:hover {
      color: var(--ako-primary);
    }
    .fk-cat-list li a:hover .fk-cat-icon {
      background: var(--ako-primary);
      color: #fff;
    }
    .fk-cat-icon {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      background: var(--ako-primary-soft);
      color: var(--ako-primary);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      margin-bottom: 6px;
      transition: background-color 0.15s ease, color 0.15s ease;
      overflow: hidden;
    }
    .ako-cat-custom-img {
      width: 72%;
      height: 72%;
      object-fit: contain;
      display: block;
    }
    .fk-section {
      background: var(--ako-surface);
      border: 1px solid var(--ako-border);
      box-shadow: 0 1px 3px rgba(18, 28, 21, 0.05);
      margin-bottom: 18px;
      border-radius: 8px;
    }
    .fk-section-header {
      padding: 15px 20px;
      border-bottom: 1px solid var(--ako-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
    }
    .fk-section-title {
      font-size: 19px;
      font-weight: 700;
      letter-spacing: -0.015em;
      color: var(--ako-ink);
      margin: 0;
    }
    .fk-view-all {
      background: var(--ako-primary);
      color: #fff !important;
      font-weight: 600;
      font-size: 12.5px;
      padding: 7px 16px;
      border-radius: 6px;
      border: none;
      transition: background-color 0.15s ease;
    }
    .fk-view-all:hover {
      background: var(--ako-primary-dark);
    }
    .fk-card {
      background: var(--ako-surface);
      border: 1px solid var(--ako-border);
      border-radius: 8px;
      padding: 14px;
      margin-bottom: 16px;
      position: relative;
      transition: border-color 0.18s ease, box-shadow 0.18s ease;
      height: 332px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .fk-card:hover {
      border-color: #c2d4be;
      box-shadow: 0 6px 20px rgba(18, 28, 21, 0.08);
    }
    .fk-card-img {
      height: 176px;
      background: #fafbfa;
      border-radius: 6px;
      padding: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 12px;
    }
    .fk-card-img img {
      max-height: 156px;
      max-width: 100%;
      object-fit: contain;
      transition: transform 0.22s ease;
    }
    .fk-card:hover .fk-card-img img {
      transform: scale(1.04);
    }
    .fk-card-title {
      font-size: 14px;
      font-weight: 600;
      line-height: 1.4;
      color: var(--ako-ink);
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
      margin-bottom: 6px;
      min-height: 39px;
      text-decoration: none;
    }
    .fk-card-title:hover {
      color: var(--ako-primary);
      text-decoration: none;
    }
    .fk-price {
      font-size: 17px;
      font-weight: 700;
      font-variant-numeric: tabular-nums;
      color: var(--ako-ink);
    }
    .fk-assured {
      display: inline-block;
      background: var(--ako-primary-soft);
      color: var(--ako-primary);
      font-size: 11px;
      font-weight: 700;
      padding: 2px 7px;
      border-radius: 4px;
      margin-left: 6px;
    }
    .fk-btn-cart {
      background-color: var(--ako-cta-cart) !important;
      border-color: var(--ako-cta-cart) !important;
      color: #fff !important;
      font-weight: 700;
      border-radius: 6px !important;
      transition: background-color 0.15s ease;
    }
    .fk-btn-cart:hover {
      background-color: var(--ako-cta-cart-hover) !important;
      border-color: var(--ako-cta-cart-hover) !important;
    }
    .fk-btn-buy {
      background-color: var(--ako-cta-buy) !important;
      border-color: var(--ako-cta-buy) !important;
      color: #fff !important;
      font-weight: 700;
      border-radius: 6px !important;
      transition: background-color 0.15s ease;
    }
    .fk-btn-buy:hover {
      background-color: var(--ako-cta-buy-hover) !important;
      border-color: var(--ako-cta-buy-hover) !important;
    }
    .fk-btn-primary {
      background-color: var(--ako-primary) !important;
      border-color: var(--ako-primary) !important;
      color: #fff !important;
      font-weight: 600;
      border-radius: 6px !important;
    }
    .fk-btn-primary:hover {
      background-color: var(--ako-primary-dark) !important;
      border-color: var(--ako-primary-dark) !important;
    }
    .nav-pills > li.active > a,
    .nav-pills > li.active > a:focus,
    .nav-pills > li.active > a:hover {
      background-color: var(--ako-primary);
      border-radius: 6px;
    }
    .fk-trust-icon {
      width: 44px;
      height: 44px;
      border-radius: 10px;
      background: var(--ako-primary-soft);
      color: var(--ako-primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      margin-bottom: 6px;
    }
    .fk-footer {
      background-color: var(--ako-footer) !important;
      color: #e4e9e4;
      border-top: none !important;
      padding: 40px 0 22px;
    }
    .fk-footer h5 {
      color: #8fa093;
      font-size: 11.5px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      margin-bottom: 14px;
    }
    .fk-footer ul {
      list-style: none;
      padding: 0;
      margin: 0;
    }
    .fk-footer ul li {
      margin-bottom: 8px;
    }
    .fk-footer ul li a {
      color: #e4e9e4;
      font-size: 13px;
    }
    .fk-footer ul li a:hover {
      color: #fff;
      text-decoration: underline;
    }
    .fk-footer-bottom {
      border-top: 1px solid #26352a;
      margin-top: 28px;
      padding-top: 18px;
      font-size: 13px;
      color: #c5d0c7;
    }

    /* Auth Pages */
    body.ako-auth-body {
      background: linear-gradient(135deg, #eef5ea 0%, #f4f6f4 55%, #e8efe6 100%) !important;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 15px;
    }
    .ako-auth-wrap {
      width: 100%;
      max-width: 820px;
      background: var(--ako-surface);
      border: 1px solid var(--ako-border);
      border-radius: 12px;
      box-shadow: 0 14px 40px rgba(18, 28, 21, 0.1);
      overflow: hidden;
      display: flex;
      flex-wrap: wrap;
    }
    .ako-auth-aside {
      background: linear-gradient(160deg, var(--ako-primary) 0%, var(--ako-primary-dark) 100%);
      color: #fff;
      padding: 36px 30px;
      width: 40%;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .ako-auth-aside h2 {
      font-size: 24px;
      font-weight: 800;
      margin: 0 0 8px;
      letter-spacing: -0.02em;
    }
    .ako-auth-aside p {
      color: rgba(255, 255, 255, 0.85);
      font-size: 13.5px;
      line-height: 1.55;
    }
    .ako-auth-perks {
      list-style: none;
      padding: 0;
      margin: 24px 0 0;
    }
    .ako-auth-perks li {
      font-size: 13px;
      margin-bottom: 10px;
      color: rgba(255, 255, 255, 0.92);
    }
    .ako-auth-perks li i {
      color: #fde047;
      width: 20px;
    }
    .ako-auth-main {
      width: 60%;
      padding: 36px 34px;
    }
    .ako-auth-title {
      font-size: 22px;
      font-weight: 700;
      color: var(--ako-ink);
      margin: 0 0 6px;
    }
    .ako-auth-sub {
      font-size: 13.5px;
      color: var(--ako-muted);
      margin: 0 0 22px;
    }
    .ako-auth-main .form-control {
      height: 40px;
      border-radius: 6px;
      border: 1px solid #d5ddd5;
      box-shadow: none;
    }
    .ako-auth-main .form-control:focus {
      border-color: var(--ako-primary);
    }
    .ako-auth-links {
      margin-top: 20px;
      padding-top: 16px;
      border-top: 1px solid var(--ako-border);
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 8px;
      font-size: 13px;
    }
    .ako-auth-links a {
      color: var(--ako-primary);
      font-weight: 600;
    }

    /* Cart Table */
    .ako-cart-table > thead > tr > th {
      background: #f8faf8;
      color: var(--ako-muted);
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
      border-bottom: 1px solid var(--ako-border) !important;
      padding: 12px 10px;
    }
    .ako-cart-table > tbody > tr > td {
      vertical-align: middle !important;
      padding: 12px 10px;
      border-color: #eef2ee !important;
    }
    .ako-cart-thumb {
      width: 56px;
      height: 56px;
      object-fit: contain;
      background: #fafbfa;
      border: 1px solid var(--ako-border);
      border-radius: 6px;
      padding: 4px;
    }
    .ako-cart-total-row td {
      background: var(--ako-primary-soft);
      font-size: 16px;
      color: var(--ako-ink);
    }

    /* Product Detail Page */
    .ako-product-stage {
      background: #fafbfa;
      border: 1px solid var(--ako-border);
      border-radius: 8px;
      padding: 24px;
      margin-bottom: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 340px;
    }
    .ako-product-title {
      font-size: 24px;
      font-weight: 700;
      line-height: 1.3;
      letter-spacing: -0.015em;
      color: var(--ako-ink);
      margin: 6px 0 10px;
    }
    .ako-product-price {
      font-size: 28px;
      font-weight: 800;
      font-variant-numeric: tabular-nums;
      color: var(--ako-ink);
      margin: 12px 0;
    }
    .ako-product-highlights {
      background: var(--ako-primary-soft);
      border: 1px solid #dbe9d4;
      border-radius: 8px;
      padding: 14px 16px;
      margin: 16px 0;
    }
    .ako-product-highlights p {
      margin: 0 0 8px;
      font-size: 13.5px;
      color: var(--ako-ink);
    }
    .ako-product-highlights p:last-child {
      margin-bottom: 0;
    }
    .ako-product-desc {
      max-width: 68ch;
      line-height: 1.7;
      color: #2f3b33;
      font-size: 14.5px;
    }
    .ako-product-info {
      padding-left: 28px;
    }
    @media (max-width: 991px) {
      .ako-product-info {
        padding-left: 15px;
        margin-top: 22px;
      }
    }

    /* Marketing Posters & Flyers (Horizontal Auto-Slideshow) */
    .ako-slider-wrap {
      position: relative;
      margin-bottom: 22px;
    }
    .ako-slider-track {
      display: flex;
      gap: 16px;
      overflow-x: auto;
      scroll-behavior: smooth;
      scroll-snap-type: x mandatory;
      scrollbar-width: none;
      -ms-overflow-style: none;
      padding: 2px 2px 6px;
    }
    .ako-slider-track::-webkit-scrollbar {
      display: none;
    }
    .ako-slider-nav {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 1px solid var(--ako-border);
      background: rgba(255, 255, 255, 0.94);
      color: var(--ako-ink);
      display: flex;
      align-items: center;
      justify-content: center;
      box-shadow: 0 4px 12px rgba(18, 28, 21, 0.16);
      cursor: pointer;
      z-index: 4;
      transition: background-color 0.15s ease, color 0.15s ease;
    }
    .ako-slider-nav:hover {
      background: var(--ako-primary);
      color: #fff;
      border-color: var(--ako-primary);
    }
    .ako-slider-nav--prev { left: 10px; }
    .ako-slider-nav--next { right: 10px; }

    .ako-flyer {
      flex: 0 0 420px;
      scroll-snap-align: start;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 14px;
      padding: 0;
      text-decoration: none !important;
      position: relative;
      overflow: hidden;
      height: 260px;
      aspect-ratio: 420 / 260;
      box-shadow: 0 8px 22px rgba(18, 28, 21, 0.14);
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }
    .ako-flyer--wide {
      flex: 0 0 600px;
      height: 290px;
      aspect-ratio: 600 / 290;
    }
    .ako-spotlight-poster {
      width: 100%;
      flex: none;
      height: 280px;
      margin-bottom: 20px;
    }
    .ako-flyer img.ako-flyer-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }
    .ako-flyer img.ako-flyer-img--contain {
      width: 100%;
      height: 100%;
      object-fit: contain;
      padding: 20px;
      background: rgba(255, 255, 255, 0.92);
      display: block;
    }
    .ako-flyer:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 30px rgba(18, 28, 21, 0.2);
    }
    .ako-flyer--green { background: linear-gradient(135deg, #296905 0%, #1a4703 100%); }
    .ako-flyer--amber { background: linear-gradient(135deg, #b45309 0%, #78350f 100%); }
    .ako-flyer--slate { background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); }
    .ako-flyer--orange { background: linear-gradient(135deg, #ea580c 0%, #9a3412 100%); }
    .ako-flyer-tag {
      display: inline-block;
      background: rgba(255, 255, 255, 0.2);
      color: #fde047;
      font-size: 11.5px;
      font-weight: 700;
      padding: 5px 12px;
      border-radius: 999px;
      letter-spacing: 0.02em;
      align-self: flex-start;
    }
    .ako-flyer h3 {
      font-size: 22px;
      font-weight: 800;
      margin: 12px 0 6px;
      line-height: 1.22;
      color: #fff;
    }
    .ako-flyer p {
      font-size: 13.5px;
      color: rgba(255, 255, 255, 0.9);
      margin: 0 0 16px;
      line-height: 1.45;
    }
    .ako-flyer-cta {
      display: inline-block;
      background: #fff;
      color: var(--ako-ink);
      font-size: 12.5px;
      font-weight: 700;
      padding: 8px 16px;
      border-radius: 6px;
      align-self: flex-start;
    }

    /* Middle Scrollable Product Categories */
    .ako-cat-tile {
      flex: 0 0 240px;
      scroll-snap-align: start;
      background: var(--ako-surface);
      border: 1px solid var(--ako-border);
      border-radius: 12px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      text-decoration: none !important;
      color: var(--ako-ink);
      transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .ako-cat-tile:hover {
      border-color: var(--ako-primary);
      box-shadow: 0 10px 24px rgba(18, 28, 21, 0.1);
      transform: translateY(-2px);
    }
    .ako-cat-tile-stage {
      height: 118px;
      background: linear-gradient(180deg, #f6f9f5 0%, #eef5ea 100%);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 14px;
      position: relative;
      border-bottom: 1px solid var(--ako-border);
    }
    .ako-cat-tile-stage img {
      max-height: 90px;
      max-width: 100%;
      object-fit: contain;
      transition: transform 0.22s ease;
    }
    .ako-cat-tile:hover .ako-cat-tile-stage img {
      transform: scale(1.05);
    }
    .ako-cat-tile-icon {
      width: 56px;
      height: 56px;
      border-radius: 14px;
      background: #fff;
      color: var(--ako-primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 24px;
      box-shadow: 0 3px 10px rgba(18, 28, 21, 0.08);
    }
    .ako-cat-tile-badge {
      position: absolute;
      bottom: 8px;
      right: 8px;
      width: 28px;
      height: 28px;
      border-radius: 8px;
      background: #fff;
      color: var(--ako-primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13px;
      box-shadow: 0 2px 6px rgba(18, 28, 21, 0.12);
    }
    .ako-cat-tile-body {
      padding: 12px 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .ako-cat-tile h4 {
      margin: 0 0 2px;
      font-size: 15px;
      font-weight: 700;
      color: var(--ako-ink);
    }
    .ako-cat-tile-count {
      font-size: 12px;
      font-weight: 600;
      color: var(--ako-muted);
    }
    .ako-cat-tile-arrow {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: var(--ako-primary-soft);
      color: var(--ako-primary);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 14px;
      flex-shrink: 0;
      transition: background-color 0.15s ease, color 0.15s ease;
    }
    .ako-cat-tile:hover .ako-cat-tile-arrow {
      background: var(--ako-primary);
      color: #fff;
    }
    .ako-spotlight-flyer {
      background: linear-gradient(120deg, #121c15 0%, #296905 100%);
      border-radius: 12px;
      padding: 28px 32px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      flex-wrap: wrap;
      box-shadow: 0 6px 20px rgba(18, 28, 21, 0.12);
    }
    .ako-product-flyer {
      background: linear-gradient(115deg, #18221b 0%, #296905 70%, #368009 100%);
      border-radius: 12px;
      padding: 28px 32px;
      margin-bottom: 22px;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
      flex-wrap: wrap;
      box-shadow: 0 8px 24px rgba(18, 28, 21, 0.14);
    }
    .ako-product-flyer-img {
      background: #fff;
      border-radius: 10px;
      padding: 14px;
      width: 195px;
      height: 155px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .ako-product-flyer-img img {
      max-width: 100%;
      max-height: 126px;
      object-fit: contain;
    }
    /* Customer Notifications & Live Push Toast */
    .ako-notif-menu {
      width: 320px;
      padding: 0;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid var(--ako-border);
      box-shadow: 0 12px 30px rgba(18, 28, 21, 0.16);
    }
    .ako-notif-header {
      padding: 10px 14px;
      background: #f8faf8;
      border-bottom: 1px solid var(--ako-border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-weight: 700;
      font-size: 13px;
      color: var(--ako-ink);
    }
    .ako-notif-list {
      max-height: 290px;
      overflow-y: auto;
      list-style: none;
      margin: 0;
      padding: 0;
    }
    .ako-notif-item a {
      display: block;
      padding: 10px 14px;
      border-bottom: 1px solid #f1f4f1;
      text-decoration: none;
      color: var(--ako-ink);
      transition: background-color 0.12s ease;
    }
    .ako-notif-item a:hover {
      background: var(--ako-primary-soft);
    }
    @keyframes akoToastIn {
      0% { opacity: 0; transform: translateY(18px); }
      100% { opacity: 1; transform: translateY(0); }
    }
    .ako-push-toast {
      position: fixed;
      right: 20px;
      bottom: 20px;
      z-index: 1050;
      width: 340px;
      max-width: calc(100vw - 24px);
      background: #fff;
      border: 1px solid var(--ako-border);
      border-left: 4px solid var(--ako-primary);
      border-radius: 10px;
      box-shadow: 0 14px 34px rgba(18, 28, 21, 0.22);
      padding: 14px 16px;
      animation: akoToastIn 0.32s cubic-bezier(0.22, 1, 0.36, 1) forwards;
      display: none;
    }

    .ako-back-to-top {
      position: fixed;
      left: 20px;
      bottom: 20px;
      z-index: 1040;
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--ako-primary);
      color: #fff;
      border: none;
      box-shadow: 0 6px 18px rgba(18, 28, 21, 0.22);
      display: none;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background-color 0.15s ease, transform 0.15s ease;
    }
    .ako-back-to-top:hover {
      background: var(--ako-primary-dark);
      transform: translateY(-2px);
    }

    .ako-mobile-actions {
      display: none;
    }
    @media (max-width: 767px) {
      .fk-header .navbar {
        min-height: 52px;
      }
      .fk-header .navbar-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 2px;
        margin-left: 0;
        margin-right: 0;
      }
      .fk-header .navbar-header::before,
      .fk-header .navbar-header::after {
        display: none !important;
        content: none !important;
      }
      .fk-brand {
        padding: 8px 8px 6px 0;
      }
      .fk-brand-name {
        font-size: 19px;
      }
      .fk-brand-sub {
        font-size: 10.5px;
      }
          .ako-mobile-actions {
        display: inline-flex !important;
        align-items: center;
        gap: 8px;
      }
      .ako-mobile-cart {
        color: #fff !important;
        font-size: 17px;
        padding: 6px 8px;
        position: relative;
        text-decoration: none !important;
      }
      .ako-mobile-cart .cart_count {
        font-size: 10px;
        padding: 2px 5px;
        vertical-align: top;
        margin-left: 2px;
      }
      .fk-header .navbar-toggle {
        border: 1px solid rgba(255,255,255,0.28);
        border-radius: 6px;
        padding: 6px 10px;
      }
      .fk-header .navbar-collapse {
        border-top: 1px solid rgba(255,255,255,0.16);
        box-shadow: none;
        padding-bottom: 10px;
      }
      .fk-search-form {
        margin: 10px 0 6px;
        max-width: 100%;
        width: 100%;
        padding: 0;
        border: none;
        box-shadow: none;
      }
      .fk-header .navbar-nav {
        margin: 4px 0 0;
      }
      .fk-header .navbar-nav .open .dropdown-menu {
        background: #fff;
        border-radius: 6px;
        margin: 4px 0 8px;
      }
      .fk-header .navbar-nav .open .dropdown-menu > li > a {
        color: var(--ako-ink) !important;
      }
      .fk-cat-strip {
        padding: 9px 0;
      }
      .fk-cat-list {
        flex-wrap: nowrap;
        overflow-x: auto;
        justify-content: flex-start;
        gap: 16px;
        padding: 2px 12px;
        scrollbar-width: none;
      }
      .fk-cat-list::-webkit-scrollbar {
        display: none;
      }
      .fk-cat-list li {
        flex: 0 0 auto;
      }
      .fk-nav-link {
        padding: 10px 12px !important;
      }
      .fk-login-btn {
        margin: 6px 12px 4px;
        display: inline-block;
      }
      .fk-section-header {
        padding: 12px 14px;
        flex-wrap: wrap;
      }
      .fk-section-title {
        font-size: 16.5px;
      }
      /* 2-Column Mobile Product Cards */
      .fk-section > .row,
      .fk-section > div > .row {
        margin-left: -6px;
        margin-right: -6px;
      }
      .col-xs-6 {
        padding-left: 6px;
        padding-right: 6px;
      }
      .fk-card {
        height: 262px;
        padding: 10px;
        margin-bottom: 12px;
      }
      .fk-card-img {
        height: 118px;
        padding: 6px;
        margin-bottom: 8px;
      }
      .fk-card-img img {
        max-height: 104px;
      }
      .fk-card-title {
        font-size: 12.5px;
        min-height: 34px;
        margin-bottom: 4px;
      }
      .fk-price {
        font-size: 14px;
        display: block;
      }
      .fk-assured {
        font-size: 10px;
        padding: 2px 5px;
        margin-left: 0;
        margin-top: 3px;
      }
      .akoimart-badge {
        top: 8px;
        left: 8px;
        padding: 2px 6px;
        font-size: 9.5px;
      }
      .ako-product-stage {
        min-height: 240px;
        padding: 16px;
      }
      .ako-product-title {
        font-size: 20px;
      }
      .ako-product-price {
        font-size: 24px;
      }
      .ako-slider-nav {
        width: 36px;
        height: 36px;
        font-size: 13px;
      }
      .ako-mobile-cart {
        min-width: 44px;
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
      }
      .fk-header .navbar-toggle {
        min-width: 44px;
        min-height: 44px;
      }
      .carousel-inner .item img {
        min-height: 145px;
        max-height: 220px !important;
        aspect-ratio: 1200 / 420;
      }
      .ako-spotlight-poster {
        height: auto;
        min-height: 135px;
        aspect-ratio: 1200 / 360;
        margin-bottom: 14px;
      }
      .ako-flyer {
        flex: 0 0 86%;
        height: auto;
        aspect-ratio: 420 / 260;
      }
      .ako-flyer--wide {
        flex: 0 0 90%;
        height: auto;
        aspect-ratio: 600 / 290;
      }
      .ako-cat-tile {
        flex: 0 0 175px;
      }
      .ako-cat-tile-stage {
        height: 92px;
        padding: 10px;
      }
      .ako-cat-tile-stage img {
        max-height: 70px;
      }
    }

    /* Order Tracking Timeline */
    .ako-track-steps {
      display: flex;
      justify-content: space-between;
      position: relative;
      margin: 24px 0 28px;
      padding: 0;
      list-style: none;
    }
    .ako-track-steps::before {
      content: '';
      position: absolute;
      top: 19px;
      left: 8%;
      right: 8%;
      height: 3px;
      background: var(--ako-border);
      z-index: 1;
    }
    .ako-track-step {
      flex: 1;
      text-align: center;
      position: relative;
      z-index: 2;
    }
    .ako-track-dot {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #fff;
      border: 3px solid var(--ako-border);
      color: var(--ako-muted);
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 16px;
      margin-bottom: 8px;
    }
    .ako-track-step.is-done .ako-track-dot {
      background: var(--ako-primary);
      border-color: var(--ako-primary);
      color: #fff;
    }
    .ako-track-step.is-active .ako-track-dot {
      background: #fff;
      border-color: var(--ako-primary);
      color: var(--ako-primary);
      box-shadow: 0 0 0 4px var(--ako-primary-soft);
    }
    .ako-track-label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: var(--ako-muted);
    }
    .ako-track-step.is-done .ako-track-label,
    .ako-track-step.is-active .ako-track-label {
      color: var(--ako-ink);
    }

    /* Elevated Checkout */
    .ako-payment-options {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 12px;
      margin-bottom: 16px;
    }
    .ako-payment-card {
      border: 1.5px solid var(--ako-border);
      border-radius: 8px;
      padding: 12px 14px;
      cursor: pointer;
      display: flex;
      align-items: flex-start;
      gap: 10px;
      transition: border-color 0.15s ease, background-color 0.15s ease;
      margin: 0;
      font-weight: 500;
    }
    .ako-payment-card.is-selected {
      border-color: var(--ako-primary);
      background: var(--ako-primary-soft);
    }
    .ako-payment-card input {
      margin-top: 3px;
    }
    .ako-location-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 6px;
      flex-wrap: wrap;
    }
    .ako-loc-btn {
      background: var(--ako-primary-soft);
      color: var(--ako-primary);
      border: 1px solid #c7dec0;
      border-radius: 6px;
      font-size: 12px;
      font-weight: 700;
      padding: 4px 10px;
      cursor: pointer;
    }
    .ako-loc-btn:hover {
      background: var(--ako-primary);
      color: #fff;
    }
    .ako-checkout-summary {
      background: #f8faf8;
      border: 1px solid var(--ako-border);
      border-radius: 8px;
      padding: 16px;
      margin-bottom: 18px;
    }
    .ako-checkout-row {
      display: flex;
      justify-content: space-between;
      font-size: 13.5px;
      margin-bottom: 8px;
      color: var(--ako-muted);
    }
    .ako-checkout-row.is-total {
      border-top: 1px solid var(--ako-border);
      padding-top: 10px;
      margin-top: 10px;
      margin-bottom: 0;
      font-size: 16px;
      font-weight: 800;
      color: var(--ako-ink);
    }
    .ako-loc-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      color: rgba(255,255,255,0.92);
      font-size: 12px;
      cursor: pointer;
      padding: 4px 10px;
      border-radius: 999px;
      background: rgba(255,255,255,0.12);
      border: none;
      margin-left: 8px;
    }
    .ako-loc-pill:hover {
      background: rgba(255,255,255,0.2);
      color: #fff;
    }
    @media (max-width: 575px) {
      .ako-payment-options {
        grid-template-columns: 1fr;
      }
      .ako-track-label {
        font-size: 11px;
      }
    }

    /* Animated Success Popup */
    @keyframes akoPopIn {
      0% { opacity: 0; transform: translateY(16px) scale(0.93); }
      100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes akoDrawCircle {
      0% { stroke-dashoffset: 166; }
      100% { stroke-dashoffset: 0; }
    }
    @keyframes akoDrawCheck {
      0% { stroke-dashoffset: 48; }
      100% { stroke-dashoffset: 0; }
    }
    @keyframes akoRingPulse {
      0% { transform: scale(0.85); opacity: 0.7; }
      100% { transform: scale(1.45); opacity: 0; }
    }
    #akoSuccessModal.in .modal-content {
      animation: akoPopIn 0.36s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }
    .ako-success-icon-wrap {
      position: relative;
      width: 74px;
      height: 74px;
      margin: 0 auto 16px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .ako-success-pulse {
      position: absolute;
      inset: 0;
      border-radius: 50%;
      background: var(--ako-primary-soft);
      animation: akoRingPulse 1.1s ease-out 0.25s 1 forwards;
    }
    .ako-success-svg {
      width: 68px;
      height: 68px;
      position: relative;
      z-index: 2;
    }
    .ako-success-circle {
      stroke: var(--ako-primary);
      stroke-width: 3.5;
      fill: var(--ako-primary-soft);
      stroke-dasharray: 166;
      stroke-dashoffset: 166;
      animation: akoDrawCircle 0.45s ease-out 0.1s forwards;
    }
    .ako-success-check {
      stroke: var(--ako-primary);
      stroke-width: 4;
      stroke-linecap: round;
      stroke-linejoin: round;
      fill: none;
      stroke-dasharray: 48;
      stroke-dashoffset: 48;
      animation: akoDrawCheck 0.3s ease-out 0.45s forwards;
    }

    @media (max-width: 767px) {
      .ako-auth-aside,
      .ako-auth-main {
        width: 100%;
      }
      .ako-auth-aside {
        padding: 24px 22px;
      }
      .ako-auth-main {
        padding: 26px 22px;
      }
      .fk-cat-list {
        gap: 14px;
      }
      .fk-nav-link {
        padding-top: 10px !important;
        padding-bottom: 10px !important;
      }
      .fk-login-btn {
        margin: 8px 15px;
        display: inline-block;
      }
      .fk-section-header {
        padding: 12px 15px;
      }
      .fk-section-title {
        font-size: 17px;
      }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
      }
    }

    </style>

</head>