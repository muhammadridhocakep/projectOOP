<?php

class User
{
    protected $nama;
    protected $noHp;

    public function __construct($nama, $noHp)
    {
        if (empty($nama)) {
            throw new Exception("Nama tidak boleh kosong");
        }

        if (strlen($noHp) < 10) {
            throw new Exception("Nomor HP minimal 10 digit");
        }

        $this->nama = $nama;
        $this->noHp = $noHp;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getNoHp()
    {
        return $this->noHp;
    }

    public function getStatus()
    {
        return "User";
    }
}

class Pelanggan extends User
{

    private $poin = 0;

    public function getStatus()
    {
        return "Member";
    }

    public function tambahPoin($total)
    {
        $this->poin += floor($total / 10000);
    }

    public function getPoin()
    {
        return $this->poin;
    }
}

class Layanan
{

    private $jenisLayanan;
    private $tarif;

    public function __construct($jenisLayanan)
    {

        $this->jenisLayanan = $jenisLayanan;

        switch ($jenisLayanan) {
            case "GoRide Reguler":
                $this->tarif = 2500;
                break;

            case "GoRide Prioritas":
                $this->tarif = 3000;
                break;

            case "GoCar":
                $this->tarif = 4500;
                break;

            case "GoCar XL":
                $this->tarif = 6000;
                break;

            case "GoFood":
                $this->tarif = 2000;
        }
    }

    public function getTarif()
    {
        return $this->tarif;
    }

    public function getJenisLayanan()
    {
        return $this->jenisLayanan;
    }
}

class Voucher
{

    public $kodeVoucher;
    private $diskonPersen;

    public function __construct($kodeVoucher)
    {
        $this->kodeVoucher = $kodeVoucher;

        if ($kodeVoucher == "") {
            $this->diskonPersen = 0;
        } elseif ($kodeVoucher == "HEMAT10") {
            $this->diskonPersen = 0.10;
        } elseif ($kodeVoucher == "HEMAT20") {
            $this->diskonPersen = 0.20;
        } elseif ($kodeVoucher == "HEMAT30") {
            $this->diskonPersen = 0.30;
        } else {
            throw new Exception("Voucher tidak terdaftar");
        }
    }

    public function hitungDiskon($subtotal)
    {
        return $subtotal * $this->diskonPersen;
    }
}

class Pembayaran
{

    protected $metode;

    public function __construct($metode)
    {
        $this->metode = $metode;
    }

    public function getMetode()
    {
        return $this->metode;
    }

    public function bayar()
    {
        return "Pembayaran berhasil";
    }

    public function getBiayaAdmin()
    {
        return 0;
    }
}

class EWallet extends Pembayaran
{

    public function getBiayaAdmin()
    {
        return 1000;
    }
}

class TransferBank extends Pembayaran
{

    public function getBiayaAdmin()
    {
        return 2500;
    }
}

class Cash extends Pembayaran
{

    public function getBiayaAdmin()
    {
        return 0;
    }
}

class Transaksi
{
    public $pelanggan;
    private $layanan;
    private $pembayaran;
    private $voucher;
    private $jarakTempuh;

    private $total = 0;

    private static $totalTransaksi = 0;

    public function __construct(
        $pelanggan,
        $layanan,
        $pembayaran,
        $voucher,
        $jarakTempuh
    ) {
        $this->pelanggan = $pelanggan;
        $this->layanan = $layanan;
        $this->pembayaran = $pembayaran;
        $this->voucher = $voucher;
        $this->jarakTempuh = $jarakTempuh;

        self::$totalTransaksi++;
    }

    public function hitungSubTotal()
    {
        return $this->jarakTempuh * $this->layanan->getTarif();
    }

    public function hitungDiskon()
    {

        $subtotal = $this->hitungSubTotal();

        $diskonMember = 0;

        if ($subtotal > 50000) {
            $diskonMember = $subtotal * 0.05;
        }

        $diskonVoucher = $this->voucher->hitungDiskon($subtotal);

        return $diskonMember + $diskonVoucher;
    }

    public function hitungBiayaAdmin()
    {
        return $this->pembayaran->getBiayaAdmin();
    }

    public function hitungTotal()
    {

        $this->total =
            $this->hitungSubTotal()
            - $this->hitungDiskon()
            + $this->hitungBiayaAdmin();

        return max(0, $this->total);
    }

    public function getTotal()
    {
        return $this->total;
    }

    public static function getTotalTransaksi()
    {
        return self::$totalTransaksi;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Sistem Ojek Online</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f4f7;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }

        input,
        select,
        button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
        }

        button {
            background: #1f3c88;
            color: white;
            border: none;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #f8f8f8;
            border-radius: 8px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Sistem Ojek Online</h2>

        <form method="post">

            <label>Nama</label>
            <input type="text" name="nama" required>

            <label>No HP</label>
            <input type="text" name="nohp" required>

            <label>Jarak Tempuh (KM)</label>
            <input type="number" name="jarak" required>

            <label>Layanan</label>
            <select name="layanan">
                <option>GoRide Reguler</option>
                <option>GoRide Prioritas</option>
                <option>GoCar</option>
                <option>GoCar XL</option>
                <option>GoFood</option>
            </select>

            <label>Voucher</label>
            <select name="voucher">
                <option value="">Tanpa Voucher</option>
                <option value="HEMAT10">HEMAT10</option>
                <option value="HEMAT20">HEMAT20</option>
                <option value="HEMAT30">HEMAT30</option>
            </select>

            <label>Metode Pembayaran</label>
            <select name="metode">
                <option value="ewallet">E-Wallet</option>
                <option value="transfer">Transfer Bank</option>
                <option value="cash">Cash</option>
            </select>

            <button type="submit" name="proses">
                Proses Transaksi
            </button>

        </form>

        <?php

        if (isset($_POST['proses'])) {

            if ($_POST['jarak'] <= 0) {

                echo "<div class='hasil'>";
                echo "<p style='color:red'>Jarak harus lebih dari 0</p>";
                echo "</div>";
            } else {

                $pelanggan = new Pelanggan(
                    $_POST['nama'],
                    $_POST['nohp']
                );

                $layanan = new Layanan(
                    $_POST['layanan']
                );

                $voucher = new Voucher(
                    strtoupper($_POST['voucher'])
                );

                if ($_POST['metode'] == "ewallet") {
                    $pembayaran = new EWallet("E-Wallet");
                } elseif ($_POST['metode'] == "transfer") {
                    $pembayaran = new TransferBank("Transfer Bank");
                } else {
                    $pembayaran = new Cash("Cash");
                }

                $transaksi = new Transaksi(
                    $pelanggan,
                    $layanan,
                    $pembayaran,
                    $voucher,
                    $_POST['jarak']
                );

                $subtotal = $transaksi->hitungSubTotal();

                if ($subtotal > 50000) {
                    $diskonMember = $subtotal * 0.05;
                } else {
                    $diskonMember = 0;
                }
                $diskonVoucher = $voucher->hitungDiskon($subtotal);
                $biayaAdmin = $transaksi->hitungBiayaAdmin();
                $total = $transaksi->hitungTotal();
                $pelanggan->tambahPoin($total);
                echo "<div class='hasil'>";
                echo "<h3>Hasil Transaksi</h3>";
                echo "Nama : " . $pelanggan->getNama() . "<br><br>";
                echo "No HP : " . $pelanggan->getNoHp() . "<br><br>";
                echo "Status : " . $pelanggan->getStatus() . "<br><br>";
                echo "Layanan : " . $layanan->getJenisLayanan() . "<br><br>";
                echo "Subtotal : Rp " . number_format($subtotal, 0, ",", ".") . "<br><br>";
                echo "Diskon Member : Rp " . number_format($diskonMember, 0, ",", ".") . "<br><br>";
                echo "Diskon Voucher : Rp " . number_format($diskonVoucher, 0, ",", ".") . "<br><br>";
                echo "Biaya Admin : Rp " . number_format($biayaAdmin, 0, ",", ".") . "<br><br>";
                echo "Total Bayar : Rp " . number_format($total, 0, ",", ".") . "<br><br>";
                echo "Poin Reward : " . $pelanggan->getPoin() . "<br><br>";
                echo "Total Transaksi : " . Transaksi::getTotalTransaksi();
                echo "</div>";
            }
        }

        ?>
    </div>
</body>

</html>