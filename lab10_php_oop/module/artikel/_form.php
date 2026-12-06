<?php
// Helper bersama untuk form tambah & ubah (bukan route; tidak ada di whitelist)
const ARTIKEL_KATEGORI = ["Teknologi" => "Teknologi", "Pendidikan" => "Pendidikan", "Umum" => "Umum"];
const ARTIKEL_STATUS   = ["draft" => "Draft", "publish" => "Publish"];

function artikel_validasi(array $in)
{
    $err = [];
    if ($in["judul"] === "" || mb_strlen($in["judul"]) > 200) $err["judul"] = "Judul wajib diisi (maks. 200 karakter).";
    if (!isset(ARTIKEL_KATEGORI[$in["kategori"]]))            $err["kategori"] = "Kategori tidak valid.";
    if (!isset(ARTIKEL_STATUS[$in["status"]]))                $err["status"] = "Status tidak valid.";
    if ($in["isi"] === "")                                    $err["isi"] = "Isi artikel wajib diisi.";
    return $err;
}

function artikel_input()
{
    return [
        "judul"    => trim($_POST["judul"] ?? ""),
        "kategori" => $_POST["kategori"] ?? "",
        "status"   => $_POST["status"] ?? "",
        "isi"      => trim($_POST["isi"] ?? "")
    ];
}

function artikel_form($submitLabel, array $val, array $err)
{
    $form = new Form("", $submitLabel);
    $form->addField("csrf_token", "", "hidden", [], ["value" => csrf_token()]);
    $form->addField("judul", "Judul", "text", [], ["required" => true, "value" => $val["judul"]]);
    $form->addField("kategori", "Kategori", "select", ARTIKEL_KATEGORI, ["value" => $val["kategori"]]);
    $form->addField("status", "Status", "radio", ARTIKEL_STATUS, ["value" => $val["status"] ?: "draft"]);
    $form->addField("isi", "Isi", "textarea", [], ["required" => true, "value" => $val["isi"]]);
    $form->setErrors($err);
    $form->displayForm();
}
