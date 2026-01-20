<?php
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $B_indo = $_POST['bind'];
    $B_ing = $_POST['bing'];
    $Mat = $_POST['mtk'];
    $Ipas = $_POST['ipas'];
    $Daskom = $_POST['daskom'];

    $rata = ($B_indo + $B_ing + $Mat + $Ipas + $Daskom) / 5;

    $kkmindo = 73;
    $kkming = 73;
    $kkmmtk = 70;
    $kkmipas = 75;
    $kkmdaskom = 75;

    if (
        $rata > 75 &&
        $B_indo >= $kkmindo &&
        $B_ing >= $kkming &&
        $Mat >= $kkmmtk &&
        $Ipas >= $kkmipas &&
        $Daskom >= $kkmdaskom
    ) {
        $status = "<font color='green'><b>LULUS</b></font>";
    } else  {
        $status = "<font color='red'><b>TIDAK LULUS</b></font>";
    }

    echo "<center>";

    echo "<h3 align='center'>HASIL LAPORAN NILAI</h3>";

    echo  "<table border='o' cellpadding='15'>
    <tr>
    <td>Nama :</td>
    <td>$nama</td>
</tr>
<tr>
    <td>NISN :</td>
    <td>$nisn</td>
</tr>
<tr>
    <td>Bahasa Indonesia :</td>
    <td>$B_indo</td>
</tr>
<tr>
    <td>Bahasa Inggris :</td>
    <td>$B_ing</td>
</tr>
<tr>
    <td>Matematika :</td>
    <td>$Mat</td>
</tr>
<tr>
    <td>IPAS :</td>
    <td>$Ipas</td>
</tr>
<tr>
    <td>Dasar Komputer :</td>
    <td>$Daskom</td>
</tr>
<tr>
    <td>Rata-rata :</td>
    <td>$rata</td>
</tr>
<tr>
    <td>Status :</td>
    <td><b>$status</b></td>
</tr>
</table>";

echo "</center>";

?>

