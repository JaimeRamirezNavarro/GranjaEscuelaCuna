<?php
// app/Controllers/PageController.php - Vistas públicas.
class PageController
{
    private function view(string $name): void
    {
        require __DIR__ . '/../Views/pages/' . $name . '.php';
    }

    public function home(): void { $this->view('index'); }
    public function navidad(): void { $this->view('navidad'); }
    public function easter(): void { $this->view('easter'); }
    public function verano(): void { $this->view('verano'); }
    public function legal(): void { $this->view('legal'); }
}
