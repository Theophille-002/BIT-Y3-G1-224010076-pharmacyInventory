<?php
use App\Support\Csrf;
function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $url): never { header('Location: ' . $url); exit; }
function flash(string $type, string $message): void { $_SESSION['flash'] = ['type'=>$type, 'message'=>$message]; }
function take_flash(): ?array { $m = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $m; }
function render(string $view, array $data=[]): void {
    extract($data, EXTR_SKIP);
    $viewFile = __DIR__ . '/../Views/' . $view . '.php';
    require __DIR__ . '/../Views/layout.php';
}
function post_only(): void { if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') { http_response_code(405); exit('POST method required.'); } }
function verify_post_csrf(): void { if (!Csrf::verify($_POST['_csrf'] ?? '')) { http_response_code(419); exit('Invalid or expired form token. Please go back and try again.'); } }
