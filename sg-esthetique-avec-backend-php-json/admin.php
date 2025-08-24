<?php
session_start();

$ADMIN_PASSWORD = "changez-moi-2025"; // <-- Modifiez ce mot de passe après déploiement.

$file = __DIR__ . "/rdv.json";
if (!file_exists($file)) { file_put_contents($file, "[]"); }

// Handle logout
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Handle login
$err = "";
if (isset($_POST["password"])) {
    if ($_POST["password"] === $ADMIN_PASSWORD) {
        $_SESSION["ok"] = true;
    } else {
        $err = "Mot de passe incorrect.";
    }
}

// Handle delete (POST)
if (isset($_SESSION["ok"]) && isset($_POST["delete"]) && isset($_POST["index"])) {
    $rdvs = json_decode(file_get_contents($file), true);
    $i = intval($_POST["index"]);
    if (isset($rdvs[$i])) {
        array_splice($rdvs, $i, 1);
        file_put_contents($file, json_encode($rdvs, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }
    header("Location: admin.php");
    exit;
}

$logged = isset($_SESSION["ok"]) && $_SESSION["ok"] === true;
$rdvs = json_decode(file_get_contents($file), true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin - RDV</title>
  <link rel="stylesheet" href="css/style.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex flex-col">
  <header class="bg-black text-white border-b border-pink-600">
    <nav class="container mx-auto flex items-center justify-between p-4">
      <a href="index.html" class="text-3xl font-playfair font-bold text-pink-500">SG Esthétique</a>
      <?php if ($logged): ?>
        <a class="text-sm hover:text-pink-400" href="?logout=1">Se déconnecter</a>
      <?php endif; ?>
    </nav>
  </header>

  <main class="container mx-auto flex-grow px-4 py-10">
    <h1 class="text-3xl font-playfair text-pink-500 mb-6">Espace Esthéticienne</h1>

    <?php if (!$logged): ?>
      <form class="max-w-sm space-y-4" method="POST">
        <p class="text-gray-300">Veuillez entrer le mot de passe pour voir les rendez-vous.</p>
        <?php if ($err): ?><p class="text-red-400"><?= htmlspecialchars($err) ?></p><?php endif; ?>
        <input class="w-full p-2 rounded-md text-black" type="password" name="password" placeholder="Mot de passe" required />
        <button class="bg-pink-500 hover:bg-pink-600 text-white font-semibold py-2 px-4 rounded-md" type="submit">Se connecter</button>
      </form>
    <?php else: ?>
      <?php if (empty($rdvs)): ?>
        <p>Aucun rendez-vous pour le moment.</p>
      <?php else: ?>
        <div class="overflow-x-auto">
          <table class="min-w-full text-left">
            <thead>
              <tr>
                <th class="p-2 border-b border-gray-700">Nom</th>
                <th class="p-2 border-b border-gray-700">Téléphone</th>
                <th class="p-2 border-b border-gray-700">Prestation</th>
                <th class="p-2 border-b border-gray-700">Date</th>
                <th class="p-2 border-b border-gray-700">Heure</th>
                <th class="p-2 border-b border-gray-700">Créé le</th>
                <th class="p-2 border-b border-gray-700">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rdvs as $i => $r): ?>
                <tr>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["nom"]) ?></td>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["telephone"]) ?></td>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["prestation"]) ?></td>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["date"]) ?></td>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["heure"]) ?></td>
                  <td class="p-2 border-b border-gray-700"><?= htmlspecialchars($r["created_at"]) ?></td>
                  <td class="p-2 border-b border-gray-700">
                    <form method="POST" onsubmit="return confirm('Supprimer ce RDV ?');">
                      <input type="hidden" name="index" value="<?= $i ?>">
                      <button class="bg-red-600 hover:bg-red-700 text-white py-1 px-2 rounded-md" name="delete" value="1" type="submit">Supprimer</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </main>

  <footer class="bg-black border-t border-pink-600 text-gray-400 text-center py-6 mt-auto">
    &copy; 2025 SG Esthétique - Tous droits réservés
  </footer>
</body>
</html>
