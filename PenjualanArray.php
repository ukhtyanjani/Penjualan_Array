<?php
echo "<h1 style='text-align: center; color: white; background: linear-gradient(135deg, #800000, #A52A2A); padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);'>--POLGAN MART--</h1>";
echo "<h2 style='text-align:center; color:#4A0000; margin-top:30px;'>Daftar Barang</h2>";

$barang = array(
    array("AK001", "Boneka Beruang", 150000),
    array("AK002", "Boneka Panda", 50000),
    array("AK003", "Boneka Berbie", 100000),
    array("AK004", "Boneka Dinosaurus", 50000),
    array("AK005", "Boneka HeloKity", 150000)
);

$jumlah_beli = array();
for ($i = 0; $i < count($barang); $i++) {
    $jumlah_beli[$i] = rand(1, 10);
}

echo "<div style='display: flex; justify-content: center;'>";
echo "<table style='border-collapse: collapse;width: 60%;background: white;border-radius: 10px;overflow: hidden;box-shadow: 0 4px 8px rgba(0,0,0,0.1);font-family: Arial, sans-serif;'>";
echo "<tr style='background: linear-gradient(135deg, #800000, #A52A2A); color: white;'>
        <th style='padding: 15px; text-align: center;'>Kode Barang</th>
        <th style='padding: 15px; text-align: left;'>Nama Barang</th>
        <th style='padding: 15px; text-align: right;'>Harga Barang</th>
      </tr>";

foreach ($barang as $index => $item) {
    $bg_color = $index % 2 == 0 ? '#FDEDEC' : '#FADBD8';
    echo "<tr style='background-color: $bg_color;'>
        <td style='padding: 12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $item[0] . "</td>
        <td style='padding: 12px;text-align:left;font-weight:bold;text-transform:uppercase;color:#4A0000;'>" . $item[1] . "</td>
        <td style='padding: 12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($item[2], 0, ',', '.') . "</td>
      </tr>";
}
echo "</table></div>";

echo "<div style='width: 80%;height: 3px;background: #A52A2A;margin: 40px auto;border-radius: 10px;'></div>";

echo "<h2 style='text-align:center; color:#4A0000; margin-top:30px;'>Daftar Pembelian</h2>";
echo "<div style='display: flex; justify-content: center;'>";
echo "<table style='border-collapse: collapse;width: 70%;background: white;border-radius: 10px;overflow: hidden;box-shadow: 0 4px 8px rgba(0,0,0,0.1);font-family: Arial, sans-serif;'>";

echo "<tr style='background: linear-gradient(135deg, #800000, #A52A2A); color: white;'>
        <th style='padding: 15px; text-align: center;'>Kode Barang</th>
        <th style='padding: 15px; text-align: left;'>Nama Barang</th>
        <th style='padding: 15px; text-align: right;'>Harga Barang</th>
        <th style='padding: 15px; text-align: center;'>Jumlah Beli</th>
      </tr>";

for ($i = 0; $i < count($barang); $i++) {
    $bg_color = $i % 2 == 0 ? '#FDEDEC' : '#FADBD8';
    echo "<tr style='background-color: $bg_color;'>
        <td style='padding: 12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $barang[$i][0] . "</td>
        <td style='padding: 12px;text-align:left;font-weight:bold;text-transform:uppercase;color:#4A0000;'>" . $barang[$i][1] . "</td>
        <td style='padding: 12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($barang[$i][2], 0, ',', '.') . "</td>
        <td style='padding: 12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $jumlah_beli[$i] . "</td>
      </tr>";
}
echo "</table></div>";

echo "<div style='width: 80%;height: 3px;background: #A52A2A;margin: 40px auto;border-radius: 10px;'></div>";

echo "<h2 style='text-align:center; color:#4A0000; margin-top:30px;'>Total Belanja</h2>";
echo "<div style='display:flex;justify-content:center;'>";
echo "<table style='width:80%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden;box-shadow:0 4px 8px rgba(0,0,0,0.1);font-family:Arial,sans-serif;'>";

echo "<tr style='background:linear-gradient(135deg,#800000,#A52A2A);color:white;'>
<th style='padding:15px;text-align:center;'>Kode Barang</th>
<th style='padding:15px;text-align:left;'>Nama Barang</th>
<th style='padding:15px;text-align:right;'>Harga Barang</th>
<th style='padding:15px;text-align:center;'>Jumlah Barang</th>
<th style='padding:15px;text-align:right;'>Total</th></tr>";

$total_belanja = 0;
for ($i = 0; $i < count($barang); $i++) {
    $total = $barang[$i][2] * $jumlah_beli[$i];
    $total_belanja += $total;
    echo "<tr><td style='padding:12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $barang[$i][0] . "</td>
    <td style='padding:12px;text-align:left;font-weight:bold;text-transform:uppercase;color:#4A0000;'>" . $barang[$i][1] . "</td>
    <td style='padding:12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($barang[$i][2], 0, ',', '.') . "</td>
    <td style='padding:12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $jumlah_beli[$i] . "</td>
    <td style='padding:12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($total, 0, ',', '.') . "</td></tr>";
}

echo "<tr style='background:#F9EBEA;font-weight:bold;color:#4A0000;'>
<td colspan='4' style='padding:15px;text-align:right;'>Total Belanja :</td>
<td style='padding:15px;text-align:right;'>Rp " . number_format($total_belanja, 0, ',', '.') . "</td></tr>";

echo "</table></div>";

echo "<div style='width: 80%;height: 3px;background: #A52A2A;margin: 40px auto;border-radius: 10px;'></div>";

echo "<h2 style='text-align:center;color:#4A0000;margin-top:30px;'>FAKTUR PEMBELIAN</h2>";
echo "<div style='display:flex;justify-content:center;'>";
echo "<table style='width:80%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden;box-shadow:0 4px 8px rgba(0,0,0,0.1);font-family:Arial,sans-serif;'>";

echo "<tr style='background:#A52A2A;color:white;'><th colspan='5' style='padding:20px;text-align:center;font-size:20px;'>FAKTUR POLGAN MART</th></tr>";

echo "<tr style='background:#FDEDEC;'><td colspan='5' style='padding:15px;text-align:center;font-weight:bold;color:#4A0000;'>
No.Faktur: PM" . date('Ymd') . rand(1000,9999) . "<br>Tanggal: " . date('d/m/Y') . " | Waktu: " . date('H:i:s') . "</td></tr>";

echo "<tr style='background:linear-gradient(135deg,#800000,#A52A2A);color:white;'>
<th style='padding:15px;text-align:center;'>No</th>
<th style='padding:15px;text-align:center;'>Kode Barang</th>
<th style='padding:15px;text-align:left;'>Nama Barang</th>
<th style='padding:15px;text-align:center;'>Jumlah</th>
<th style='padding:15px;text-align:right;'>Subtotal</th></tr>";

$grand_total = 0;
for ($i = 0; $i < count($barang); $i++) {
    $subtotal = $barang[$i][2] * $jumlah_beli[$i];
    $grand_total += $subtotal;
    echo "<tr><td style='padding:12px;text-align:center;font-weight:bold;color:#4A0000;'>" . ($i+1) . "</td>
    <td style='padding:12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $barang[$i][0] . "</td>
    <td style='padding:12px;text-align:left;font-weight:bold;text-transform:uppercase;color:#4A0000;'>" . $barang[$i][1] . "</td>
    <td style='padding:12px;text-align:center;font-weight:bold;color:#4A0000;'>" . $jumlah_beli[$i] . " pcs</td>
    <td style='padding:12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($subtotal, 0, ',', '.') . "</td></tr>";
}

echo "<tr style='background:#F5B7B1;font-weight:bold;color:#4A0000;'>
<td colspan='4' style='padding:15px;text-align:right;font-size:18px;'>TOTAL BAYAR :</td>
<td style='padding:15px;text-align:right;font-size:18px;'>Rp " . number_format($grand_total, 0, ',', '.') . "</td></tr>";

if ($grand_total < 50000) $persen_diskon = 5;
elseif ($grand_total <= 100000) $persen_diskon = 10;
else $persen_diskon = 20;

$diskon = ($persen_diskon / 100) * $grand_total;
$total_akhir = $grand_total - $diskon;

echo "<tr style='background:#FADBD8;font-weight:bold;color:#4A0000;'>
<td colspan='4' style='padding:15px;text-align:right;'>Diskon ($persen_diskon%):</td>
<td style='padding:15px;text-align:right;'>Rp " . number_format($diskon,0,',','.') . "</td></tr>";

echo "<tr style='background:#FDEDEC;'>
<td colspan='5' style='padding:15px;text-align:center;color:#800000;font-style:italic;'>Terima kasih telah berbelanja di POLGAN MART!</td></tr>";

echo "</table></div>";
echo "<div style='width: 80%;height: 3px;background: #A52A2A;margin: 40px auto;border-radius: 10px;'></div>";

echo "<h2 style='text-align:center;color:#4A0000;margin-top:40px;'>TOTAL PEMBAYARAN</h2>";
echo "<div style='display:flex;justify-content:center; margin-bottom:40px;'>";
echo "<table style='width:50%;border-collapse:collapse;background:white;border-radius:10px;overflow:hidden;
box-shadow:0 4px 8px rgba(0,0,0,0.1);font-family:Arial,sans-serif;'>";

echo "<tr style='background:linear-gradient(135deg, #800000, #A52A2A);color:white;'>
<th style='padding:15px;text-align:center;font-size:18px;'>Keterangan</th>
<th style='padding:15px;text-align:center;font-size:18px;'>Jumlah</th>
</tr>";

echo "<tr style='background:#FDEDEC;'>
<td style='padding:12px;text-align:left;font-weight:bold;color:#4A0000;'>Total Belanja</td>
<td style='padding:12px;text-align:right;font-weight:bold;color:#4A0000;'>Rp " . number_format($grand_total, 0, ',', '.') . "</td>
</tr>";

echo "<tr style='background:#FADBD8;'>
<td style='padding:12px;text-align:left;font-weight:bold;color:#4A0000;'>Diskon ($persen_diskon%)</td>
<td style='padding:12px;text-align:right;font-weight:bold;color:#4A0000;'>- Rp " . number_format($diskon, 0, ',', '.') . "</td>
</tr>";

echo "<tr style='background:#F5B7B1;font-weight:bold;color:#4A0000;'>
<td style='padding:15px;text-align:left;font-size:18px;'>TOTAL PEMBAYARAN</td>
<td style='padding:15px;text-align:right;font-size:18px;'>Rp " . number_format($total_akhir, 0, ',', '.') . "</td>
</tr>";

echo "</table></div>";
?>
