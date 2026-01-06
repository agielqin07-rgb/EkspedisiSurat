<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Ekspedisi Surat | Login</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body {
    margin: 0;
    background: #ffffff;
}

/* HEADER */
.header {
    width: 100%;
    height: 70px;
    background: #3b8f63;
    color: white;
    text-align: center;
    line-height: 70px;
    font-size: 28px;
    font-weight: bold;
}

/* LOGIN BOX */
.login-container {
    width: 100%;
    height: calc(100vh - 140px);
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-box {
    width: 420px;
    background: #e1e1e1;
    padding: 40px;
    border-radius: 6px;
    text-align: center;
}

.login-box h2 {
    margin-bottom: 30px;
    font-size: 24px;
    font-weight: bold;
}

/* INPUT */
.login-box input {
    width: 100%;
    height: 45px;
    margin-bottom: 15px;
    padding-left: 20px;
    border-radius: 25px;
    border: none;
    outline: none;
    font-size: 14px;
}

/* BUTTON */
.login-box button {
    width: 120px;
    height: 40px;
    background: #0d6efd;
    color: white;
    border: none;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
}

/* FOOTER */
.footer {
    width: 100%;
    height: 70px;
    background: #000;
    color: white;
    text-align: center;
    line-height: 70px;
    position: fixed;
    bottom: 0;
}
</style>
</head>

<body>

<div class="header">
    EKSPEDISI SURAT
</div>

<div class="login-container">
    <div class="login-box">
        <h2>LOGIN</h2>
        <form action="login.php" method="POST">
            <input type="text" name="username" placeholder="Username (ID)..." required>
            <input type="password" name="password" placeholder="Password..." required>
            <button type="submit">LOGIN</button>
        </form>
    </div>
</div>

<div class="footer">
    © Ekspedisi Surat (Kelompok 05).
</div>

</body>
</html>
