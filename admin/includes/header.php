<!DOCTYPE html>
<html>
<head>
  	<meta charset="utf-8">
  	<meta http-equiv="X-UA-Compatible" content="IE=edge">
  	<title>Akoimart - Live Easy</title>
  	<!-- Tell the browser to be responsive to screen width -->
  	<meta content="width=device-width, initial-scale=1" name="viewport">
  	<!-- Bootstrap 3.3.7 -->
  	<link rel="stylesheet" href="../bower_components/bootstrap/dist/css/bootstrap.min.css">
  	<!-- Font Awesome -->
  	<link rel="stylesheet" href="../bower_components/font-awesome/css/font-awesome.min.css">
    <!-- Select2 -->
    <link rel="stylesheet" href="../bower_components/select2/dist/css/select2.min.css">
  	<!-- Theme style -->
  	<link rel="stylesheet" href="../dist/css/AdminLTE.min.css">
  	<!-- DataTables -->
    <link rel="stylesheet" href="../bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <!-- daterange picker -->
    <link rel="stylesheet" href="../bower_components/bootstrap-daterangepicker/daterangepicker.css">
    <!-- Bootstrap time Picker -->
    <link rel="stylesheet" href="../plugins/timepicker/bootstrap-timepicker.min.css">
    <!-- bootstrap datepicker -->
    <link rel="stylesheet" href="../bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
    <!-- AdminLTE Skins. Choose a skin from the css/skins
         folder instead of downloading all of them to reduce the load. -->
    <link rel="stylesheet" href="../dist/css/skins/_all-skins.min.css">
  	<!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  	<!--[if lt IE 9]>
  	<script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  	<script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  	<![endif]-->

  	<!-- Google Font -->
  	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

  	<style type="text/css">
      :root {
        --ako-admin-primary: #296905;
        --ako-admin-primary-dark: #1f5104;
        --ako-admin-primary-soft: #eef5ea;
        --ako-admin-sidebar: #121c15;
        --ako-admin-canvas: #f4f6f4;
        --ako-admin-border: #e4e9e4;
        --ako-admin-ink: #18221b;
        --ako-admin-muted: #5f6c63;
      }

      body, h1, h2, h3, h4, h5, h6, .main-header .logo {
        font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
      }
      body {
        color: var(--ako-admin-ink);
        -webkit-font-smoothing: antialiased;
      }

      /* Top Header & Sidebar Brand Theme */
      .skin-blue .main-header .navbar {
        background-color: var(--ako-admin-primary);
        box-shadow: 0 2px 8px rgba(18, 28, 21, 0.12);
      }
      .skin-blue .main-header .logo {
        background-color: var(--ako-admin-primary-dark);
        font-weight: 800;
        letter-spacing: -0.02em;
      }
      .skin-blue .main-header .logo:hover {
        background-color: #183f03;
      }
      .skin-blue .main-header .navbar .sidebar-toggle:hover {
        background-color: var(--ako-admin-primary-dark);
      }
      .skin-blue .main-header li.user-header {
        background-color: var(--ako-admin-primary);
      }
      .skin-blue .wrapper,
      .skin-blue .main-sidebar,
      .skin-blue .left-side {
        background-color: var(--ako-admin-sidebar);
      }
      .skin-blue .sidebar-menu > li.header {
        background: #0d1510;
        color: #7c8d80;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.06em;
      }
      .skin-blue .sidebar-menu > li > a {
        border-left: 3px solid transparent;
        font-weight: 500;
        font-size: 13.5px;
      }
      .skin-blue .sidebar-menu > li:hover > a,
      .skin-blue .sidebar-menu > li.active > a,
      .skin-blue .sidebar-menu > li.menu-open > a {
        background: #1b2a1f;
        border-left-color: #65c42b;
        color: #fff;
      }
      .skin-blue .sidebar-menu > li > .treeview-menu {
        background: #16231a;
      }

      /* Canvas, Cards & Tables */
      .content-wrapper {
        background-color: var(--ako-admin-canvas);
      }
      .content-header > h1 {
        font-size: 22px;
        font-weight: 800;
        letter-spacing: -0.015em;
        color: var(--ako-admin-ink);
      }
      .box {
        border-top: 3px solid var(--ako-admin-primary);
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(18, 28, 21, 0.05);
        border-left: 1px solid var(--ako-admin-border);
        border-right: 1px solid var(--ako-admin-border);
        border-bottom: 1px solid var(--ako-admin-border);
      }
      .box-header.with-border {
        border-bottom: 1px solid var(--ako-admin-border);
        padding: 14px 18px;
      }
      .box-header .box-title {
        font-weight: 700;
        font-size: 16px;
        color: var(--ako-admin-ink);
      }
      .box-body {
        padding: 18px;
        overflow-x: auto;
      }
      .ako-kpi-card {
        background: #fff;
        border: 1px solid var(--ako-admin-border);
        border-radius: 10px;
        padding: 18px 18px 14px;
        margin-bottom: 18px;
        box-shadow: 0 2px 10px rgba(18, 28, 21, 0.05);
        transition: transform 0.16s ease, box-shadow 0.16s ease;
        position: relative;
        overflow: hidden;
      }
      .ako-kpi-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: var(--ako-kpi-accent, var(--ako-admin-primary));
      }
      .ako-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(18, 28, 21, 0.1);
      }
      .ako-kpi-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
      }
      .ako-kpi-label {
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--ako-admin-muted);
        margin-bottom: 6px;
      }
      .ako-kpi-value {
        font-size: 26px;
        font-weight: 800;
        font-variant-numeric: tabular-nums;
        color: var(--ako-admin-ink);
        line-height: 1.15;
        margin: 0;
      }
      .ako-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        flex-shrink: 0;
      }
      .ako-kpi-footer {
        margin-top: 14px;
        padding-top: 10px;
        border-top: 1px solid #f0f3f0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
      }
      .ako-kpi-footer a {
        color: var(--ako-admin-primary);
        font-weight: 700;
      }
      .ako-admin-upload-box {
        background: #f8faf8;
        border: 1.5px dashed #c2d4be;
        border-radius: 8px;
        padding: 12px;
      }
      .ako-admin-upload-preview {
        display: none;
        width: 100%;
        max-height: 150px;
        object-fit: contain;
        border-radius: 6px;
        border: 1px solid var(--ako-admin-border);
        background: #fff;
        margin-top: 8px;
      }
      @media (max-width: 767px) {
        .content-header > h1 {
          font-size: 19px;
        }
        .small-box h3 {
          font-size: 24px;
        }
        .box-body {
          padding: 12px;
        }
        .box-header .btn-group {
          display: flex;
          flex-wrap: wrap;
          gap: 4px;
        }
        .box-header .btn-group > .btn {
          float: none;
          border-radius: 6px !important;
        }
        .modal-dialog {
          margin: 10px;
        }
        .modal-body {
          padding: 14px;
        }
        input[type="file"].form-control {
          font-size: 12.5px;
          padding: 5px 8px;
        }
      }
      .small-box {
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(18, 28, 21, 0.1);
        transition: transform 0.15s ease, box-shadow 0.15s ease;
      }
      .small-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(18, 28, 21, 0.14);
      }
      .small-box h3 {
        font-variant-numeric: tabular-nums;
        font-weight: 800;
      }
      .btn-primary {
        background-color: var(--ako-admin-primary);
        border-color: var(--ako-admin-primary);
      }
      .btn-primary:hover,
      .btn-primary:focus {
        background-color: var(--ako-admin-primary-dark);
        border-color: var(--ako-admin-primary-dark);
      }
      .btn-flat {
        border-radius: 6px !important;
      }
      .table > thead > tr > th {
        background: #f8faf8;
        color: var(--ako-admin-muted);
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid var(--ako-admin-border);
      }
      .modal-content {
        border-radius: 10px;
        overflow: hidden;
      }
      .main-footer {
        background: #fff;
        border-top: 1px solid var(--ako-admin-border);
        color: var(--ako-admin-muted);
        font-size: 13px;
      }

  		.mt20{
  			margin-top:20px;
  		}
      .bold{
        font-weight:bold;
      }

      /*chart style*/
      #legend ul {
        list-style: none;
      }

      #legend ul li {
        display: inline;
        padding-left: 30px;
        position: relative;
        margin-bottom: 4px;
       /* border-radius: 5px;*/
        padding: 2px 8px 2px 28px;
        font-size: 14px;
        cursor: default;
        -webkit-transition: background-color 200ms ease-in-out;
        -moz-transition: background-color 200ms ease-in-out;
        -o-transition: background-color 200ms ease-in-out;
        transition: background-color 200ms ease-in-out;
      }

      #legend li span {
        display: block;
        position: absolute;
        left: 0;
        top: 0;
        width: 20px;
        height: 100%;
       /* border-radius: 5px;*/
      }
  	</style>
</head>