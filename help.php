<?php
session_start();
$activePage = 'help';
$pageTitle  = 'Help & Developer Info';

$developer = [
    'nama'  => 'Kiara Junaedy',
    'role'  => 'Web Developer of this web',
    'prodi' => 'Informatika Angkatan 25',
    'foto'  => "img/dev.png",
    'NIM'   => '412025012',
];

include 'includes/frame.php';
?>

<style>
  .dev-card {
    max-width: 780px;
    border: 2px solid #000;
    border-radius: 14px;
    padding: 28px;
    background-color: #ffffff;
  }

  .dev-photo {
    width: 165px;
    height: 200px;
    border-radius: 7%;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
  }

  .dev-photo img {
    width: 100%;
    height: 110%;
    object-fit: cover;
  }

  .floating-chat-btn {
    position: fixed;
    right: 24px;
    bottom: 24px;
    background-color: #5a3210;
    color: #ffffff;
    border: 4px solid #5f2b06;
    border-radius: 999px;
    padding: 12px 24px;
    display: inline-flex;
    align-items: center;
    gap: 10px;  
  }

  .floating-chat-btn:hover {
    background-color: #b6510d;
    color: #ffffff;
    transform: translateY(-2px);
  }
</style>

<main class="container-fluid px-3 px-md-4 py-4">
  <h2 class="fw-bold fs-1 mb-4">Tentang Developer</h2>

  <div class="dev-card">
    <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start gap-4">
      <div class="dev-photo">
        <img src="<?= htmlspecialchars($developer['foto']) ?>" alt="Foto Developer">
      </div>

      <!-- Nama & Detail Developer -->
      <div class="fw-bold flex-grow-1 text-md-start fs-5">
        <div class="fs-2 mb-1">Developer Card</div>
        Nama: <?= htmlspecialchars($developer['nama']) ?><br>
        Role: <?= htmlspecialchars($developer['role']) ?><br>
        Full stack: HTML, CSS, PHP, Javascript, Bootstrap<br>
        NIM: <?= htmlspecialchars($developer['NIM']) ?><br>
        Prodi: <?= htmlspecialchars($developer['prodi']) ?><br>
      </div>
    </div>
  </div>
</main>

<a
  href="https://wa.me/c/6283829829897"
  target="_blank"
  rel="noopener noreferrer"
  class="floating-chat-btn"
>
  <i class="bi bi-chat-dots-fill fs-5"></i>
  <span>Chat Langsung</span>
</a>

<?php include 'includes/foot.php'; ?>