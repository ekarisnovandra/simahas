<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Client
{
    private $api_url = "http://10.90.141.202/pemilihan/server/server.php";

    public function get($aksi, $params = [])
    {
        $url = $this->api_url . "?aksi=" . urlencode($aksi);
        if (!empty($params)) {
            $url .= "&" . http_build_query($params);
        }

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $result = curl_exec($ch);
        $err    = curl_error($ch);
        curl_close($ch);

        if ($result === false) {
            return ["status" => "error", "pesan" => "Gagal terhubung ke server: " . $err];
        }
        $decoded = json_decode($result, true);
        if (!is_array($decoded)) {
            return ["status" => "error", "pesan" => "Respons server bukan JSON: " . strip_tags($result)];
        }
        return $decoded;
    }

    public function post($aksi, $data)
    {
        $url = $this->api_url . "?aksi=" . urlencode($aksi);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_TIMEOUT, 5);
        $result = curl_exec($ch);
        $err    = curl_error($ch);
        curl_close($ch);

        if ($result === false) {
            return ["status" => "error", "pesan" => "Tidak bisa menghubungi server: " . $err];
        }
        $decoded = json_decode($result, true);
        if (!is_array($decoded)) {
            return ["status" => "error", "pesan" => "Respons server bukan JSON: " . strip_tags($result)];
        }
        return $decoded;
    }

    public function login($nim, $password)
    {
        return $this->post("login", ["nim" => $nim, "password" => $password]);
    }

    public function register($data)
    {
        return $this->post("register", $data);
    }

    public function jenis_pemilihan()
    {
        return $this->get("jenis_pemilihan");
    }

    public function pasangan($id_jenis)
    {
        return $this->get("pasangan", ["id_jenis" => $id_jenis]);
    }

    public function hasil($id_jenis, $id_mahasiswa = 0)
    {
        return $this->get("hasil", ["id_jenis" => $id_jenis, "id_mahasiswa" => $id_mahasiswa]);
    }

    public function kirim_suara($data)
    {
        return $this->post("tambah_suara", $data);
    }

    public function ubah_suara($data)
    {
        return $this->post("ubah_suara", $data);
    }

    public function hapus_suara($data)
    {
        return $this->post("hapus_suara", $data);
    }
}
?>
