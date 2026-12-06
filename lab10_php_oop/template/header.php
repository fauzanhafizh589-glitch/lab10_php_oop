<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular - Fauzan Dwi Nur Hafizh (312510180)</title>
<style>
  body{font-family:system-ui,Arial,sans-serif;margin:0;color:#222}
  header{background:#1f4e79;color:#fff;padding:12px 24px}
  header h1{margin:0;font-size:20px}
  header small{opacity:.85}
  .layout{display:flex;min-height:70vh}
  nav{width:200px;background:#eef2f6;padding:16px}
  nav a{display:block;margin-bottom:8px;color:#1f4e79;text-decoration:none}
  main{flex:1;padding:20px 28px}
  footer{background:#eef2f6;text-align:center;padding:8px;font-size:13px}
  table{border-collapse:collapse}
  td,th{padding:6px 10px;border:1px solid #ccd}
  input[type=text],input[type=email],select,textarea{width:320px;padding:5px}
  .error{color:#b00020}
  .ok{background:#e6f4ea;padding:8px 12px;border-left:4px solid #2e7d32}
  .err{background:#fdecea;padding:8px 12px;border-left:4px solid #b00020}
  button{padding:5px 12px;cursor:pointer}
  form.inline{display:inline}
</style>
</head>
<body>
<header>
  <h1>Aplikasi Modular PHP</h1>
  <small>Fauzan Dwi Nur Hafizh &middot; NIM 312510180</small>
</header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
