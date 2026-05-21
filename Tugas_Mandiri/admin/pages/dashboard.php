<style>

.dashboard-wrapper{
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 70vh;
}

.dashboard-card{
    width: 100%;
    max-width: 650px;
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.12);
    position: relative;
    overflow: hidden;
}

.dashboard-card::before{
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 8px;
    background: linear-gradient(90deg,#007bff,#1abc9c);
}

.dashboard-header{
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.dashboard-icon{
    width: 70px;
    height: 70px;
    border-radius: 50%;
    background: linear-gradient(135deg,#007bff,#1abc9c);
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 32px;
    color: white;
    box-shadow: 0 5px 15px rgba(0,123,255,0.3);
}

.dashboard-title h2{
    margin: 0;
    font-size: 30px;
    color: #2c3e50;
}

.dashboard-title p{
    margin-top: 5px;
    color: #777;
    font-size: 15px;
}

.info-box{
    background: #f8f9fa;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s;
}

.info-box:hover{
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.info-label{
    font-size: 15px;
    color: #555;
    font-weight: 600;
}

.info-value{
    font-size: 17px;
    font-weight: bold;
}

.username{
    color: #007bff;
}

.level{
    background: #1abc9c;
    color: white;
    padding: 8px 16px;
    border-radius: 30px;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.dashboard-footer{
    margin-top: 30px;
    text-align: center;
    color: #888;
    font-size: 14px;
}

</style>

<div class="dashboard-wrapper">

<div class="dashboard-card">

    <div class="dashboard-header">

        <div class="dashboard-icon">
            🛡️
        </div>

        <div class="dashboard-title">
            <h2>Dashboard Admin</h2>
            <p>
                Selamat datang di sistem admin panel
            </p>
        </div>

    </div>

    <div class="info-box">

        <div class="info-label">
            👤 Username
        </div>

        <div class="info-value username">
            <?= $_SESSION['username']; ?>
        </div>

    </div>

    <div class="info-box">

        <div class="info-label">
            🔑 Level Akses
        </div>

        <div class="info-value">
            <span class="level">
                <?= $_SESSION['level']; ?>
            </span>
        </div>

    </div>

    <div class="dashboard-footer">
        © 2026 Admin Dashboard System
    </div>

</div>

</div>