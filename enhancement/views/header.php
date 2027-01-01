<?php
// header.php
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My App</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- DataTables Bootstrap 5 CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/2.3.5/css/dataTables.bootstrap5.min.css">

  <!-- DataTables Buttons CSS -->
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.5/css/buttons.bootstrap5.min.css">

  <style>
    /* Align sorting arrows to the right */
    table.dataTable thead th .dt-column-header {
      flex-direction: row !important;
    }

    /* Align product prices to the right */
    #productTable tbody td:nth-child(3) {
      text-align: right;
    }

    /* Excel export button */
    button.buttons-excel {
      background-color: #198754 !important;
      border-color: #198754 !important;
      color: white !important;
    }

    button.buttons-excel:hover {
      background-color: #157347 !important;
      border-color: #146c43 !important;
    }

    /* Align order number and date to the left */
    #orderTable th,
    #orderTable td {
      text-align: left !important;
      vertical-align: middle;
    }

    /* Prevent action buttons from wrapping */
    #orderTable td:last-child {
      white-space: nowrap;
    }
  </style>
</head>
<body>
  <div class="container-fluid p-0 min-vh-100">
    <div class="row g-0 min-vh-100">