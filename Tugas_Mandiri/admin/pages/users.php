<style>

.user-page{
    padding: 10px;
}

.user-card{
    background: white;
    border-radius: 22px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    position: relative;
    overflow: hidden;
}

.user-card::before{
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 8px;
    background: linear-gradient(90deg,#4facfe,#00c6fb);
}

.user-header{
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.user-icon{
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg,#4facfe,#00c6fb);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 36px;
    color: white;
    box-shadow: 0 8px 20px rgba(0,198,251,0.3);
}

.user-title h2{
    margin: 0;
    font-size: 32px;
    color: #2c3e50;
}

.user-title p{
    margin-top: 8px;
    color: #777;
    font-size: 15px;
}

.user-info{
    display: grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap: 20px;
    margin-top: 20px;
}

.info-box{
    background: #f8fbff;
    border-radius: 16px;
    padding: 25px;
    transition: 0.3s;
    border: 1px solid #e3f2fd;
}

/* .info-box:hover{
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.08);
} */

.info-box h3{
    margin: 0 0 10px;
    color: #007bff;
    font-size: 18px;
}

.info-box p{
    margin: 0;
    color: #666;
    line-height: 1.6;
    font-size: 14px;
}

.footer-text{
    margin-top: 35px;
    text-align: center;
    color: #999;
    font-size: 14px;
}

</style>

<div class="user-page">

<div class="user-card">

    <div class="user-header">

        <div class="user-icon">
            👥
        </div>

        <div class="user-title">
            <h2>Halaman User</h2>

            <p>
                Kelola semua aktivitas dan informasi user dengan mudah
            </p>
        </div>

    </div>

    <div class="user-info">

        <div class="info-box">

            <h3>📋 Data User</h3>

            <p>
                Menampilkan seluruh data pengguna yang telah terdaftar
                di dalam sistem.
            </p>

        </div>

        <div class="info-box">

            <h3>🔐 Hak Akses</h3>

            <p>
                Mengatur level akses user sesuai kebutuhan sistem
                admin panel.
            </p>

        </div>

        <div class="info-box">

            <h3>📊 Aktivitas</h3>

            <p>
                Memantau seluruh aktivitas user secara realtime
                dan terstruktur.
            </p>

        </div>

        <div class="info-box">

            <h3>⚙️ Pengelolaan</h3>

            <p>
                Mempermudah proses pengelolaan data user secara
                cepat dan efisien.
            </p>

        </div>

    </div>

    <div class="footer-text">
        © 2026 User Management Dashboard
    </div>

</div>

</div>