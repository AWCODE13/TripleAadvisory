<style>
    body {
        margin: 0;
        padding: 0;
        height: 100vh;
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #0a0f24, #1a1f36);
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .glass-container {
        width: 400px;
        padding: 30px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.08);
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        backdrop-filter: blur(15px);
        border: 1px solid rgba(255,255,255,0.15);
        color: white;
        animation: fadeIn 0.7s ease;
    }

    .glass-container h2 {
        text-align: center;
        margin-bottom: 20px;
        font-weight: 600;
        letter-spacing: 1px;
        color: #b4d4ff;
        text-shadow: 0 0 10px rgba(100, 180, 255, 0.6);
    }

    label {
        font-size: 14px;
        font-weight: 500;
        color: #e8ecff;
    }

    input {
        width: 100%;
        padding: 12px;
        margin-top: 6px;
        margin-bottom: 18px;
        border-radius: 12px;
        border: none;
        outline: none;
        background: rgba(255, 255, 255, 0.12);
        color: white;
        font-size: 14px;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.2);
    }

    input::placeholder {
        color: rgba(255,255,255,0.5);
    }

    .btn {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 12px;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 5px;
        transition: 0.3s ease;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3a7bd5, #6454f0);
        color: white;
        box-shadow: 0 0 15px rgba(100, 150, 255, 0.6);
    }

    .btn-primary:hover {
        box-shadow: 0 0 25px rgba(120, 170, 255, 0.9);
        transform: translateY(-2px);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.12);
        color: #cfe0ff;
        border: 1px solid rgba(255,255,255,0.2);
        margin-top: 12px;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.18);
        transform: translateY(-2px);
        box-shadow: 0 0 10px rgba(180, 200, 255, 0.4);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="glass-container">
    <h2>Tambah Kategori</h2>

    <form action="kategori_tambah_action.php" method="POST">
        <label>Nama Kategori:</label>
        <input type="text" name="nama_kategori" required>

        <label>Link Kategori:</label>
        <input type="text" name="link_kategori" placeholder="https://contoh.com/kategori/...">

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>

    <!-- Tombol Kembali -->
    <a href="kategori.php">
        <button class="btn btn-back">← Kembali</button>
    </a>
</div>
