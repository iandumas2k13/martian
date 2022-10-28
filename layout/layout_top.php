<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="martian management system">
  <meta name="author" content="Ronald Maghilum">
  <meta name="generator" content="">
  <title>Martian</title>

  <link rel="icon" href="assets/img/mars.png">
  <link href="assets/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/icon/css/material-design-iconic-font.css" rel='stylesheet'>
  <link href="assets/vendor/jtoast/css/jquery.toast.css" rel="stylesheet">
  <link href="assets/vendor/sweetalert2/sweetalert2.min.css" rel="stylesheet">

  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jtoast/js/jquery.toast.js"></script>
  <script src="assets/vendor/jtoast/js/toast.services.js"></script>
  <script src="assets/vendor/sweetalert2/sweetalert2.all.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    .ellipsis {
      display: -webkit-box;
      -webkit-box-orient: vertical;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .ellipsis.ellipsis-line-1 {
      -webkit-line-clamp: 1;
    }
  </style>
</head>

<body>
  <?php
  require_once("layout/header.php")
  ?>

  <main>
    <div class="container">
      <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid">
          <h1 class="display-5 fw-bold">d<span class="text-danger">.</span>martian</h1>
          <p class="col-md-8 fs-4">
            It might be helpful to realize, that very probably the parents of the first native born Martians are alive today.
          </p>
          <p class="mb-0">
            — Harrison ‘Jack’ Schmitt,
          </p>
          <p>
            <a href="https://spacequotations.com/quotes-about-apollo/" class="link text-decoration-none" target="_blank">Apollo</a> 17 moonwalker.
          </p>
        </div>
      </div>