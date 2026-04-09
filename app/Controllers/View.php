<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\KategoriModel;
use App\Models\ProdukModel;
use App\Models\GamesModel;
use App\Models\BannerModel;
use App\Models\PembelianModel;
use App\Models\MetodePembayaranModel;
use App\Models\KontakModel;
use App\Models\BeritaModel;
use App\Models\TestimoniModel;
use App\Controllers\BaseController;
use CodeIgniter\HTTP\Response;
use CodeIgniter\Exceptions\PageNotFoundException;

class View extends BaseController
{
    protected $session;
    protected $userModel;
    
    public function __construct()
    {
        $this->session = session();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $bannerModel = new BannerModel();
        $popUp = $bannerModel->where('tipe', 'popup')->first();
        
        $kategoriModel = new KategoriModel();
        $kategori = $kategoriModel->findAll();

        $beritaModel = new BeritaModel();
        $berita = $beritaModel->orderBy('id', 'DESC')->findAll(3); // Get latest 3 news
        
        $settings = $this->getSettingsData();
        $web = $settings;
    
        $testimoniModel = new TestimoniModel();
        $testimoniTotal = $testimoniModel->findAll();
        $rating_global = 0;
        $satisfied_global = 0;
        if (count($testimoniTotal) > 0) {
            $rating_global = round(array_sum(array_column($testimoniTotal, 'rating')) / count($testimoniTotal), 1);
            $satisfied_global = round((count(array_filter($testimoniTotal, function($t){ return $t['rating'] >= 4; })) / count($testimoniTotal)) * 100, 2);
        }

        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'popUp' => $popUp,
            'kategori' => $kategori,
            'berita' => $berita,
            'rating_global' => $rating_global,
            'satisfied_global' => $satisfied_global,
            'total_reviews_global' => count($testimoniTotal),
        ];
    
        return view('index', $data);
    }

    public function getBanners()
    {
        
        $bannerModel = new BannerModel();
        $banner = $bannerModel->where('tipe', 'slide')->findAll();
        
        return $this->response->setJSON($banner);
    }
    
    public function getFlashSale()
    {
        $produkModel = new ProdukModel();
        $currentDateTime = date('Y-m-d H:i:s');
        $produkFs = $produkModel->where('sts_flash_sale', 'Ya')
                                ->where('status', 'aktif')
                                ->findAll();
                             
        $brandFs = array_column($produkFs, 'brand');
        
        $gamesModel = new GamesModel();
        $gamesFs = $gamesModel->whereIn('brand', $brandFs)->findAll();
        
        $data = [
            'produkFs' => $produkFs,
            'gamesFs' => $gamesFs
        ];
        
        return $this->response->setJSON($data);
    }
    
    public function getPopularGames()
    {
        $gamesModel = new GamesModel();
        $gamesPopuler = $gamesModel->where('tipe', 'Populer')->findAll();
        
        return $this->response->setJSON($gamesPopuler);
    }
    
    public function getGames()
    {
        $gamesModel = new GamesModel();
        $games = $gamesModel->findAll();
        
        return $this->response->setJSON($games);
    }

    public function getNews()
    {
        $beritaModel = new BeritaModel();
        $berita = $beritaModel->findAll();
        
        return $this->response->setJSON($berita);
    }

    public function news()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $beritaModel = new BeritaModel();
        $berita = $beritaModel->orderBy('id', 'DESC')->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'berita' => $berita,
        ];
    
        return view('news', $data);
    }
    
    public function kalkulator()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
        ];
    
        return view('kalkulator', $data);
    }
    public function kalkulatorZodiac()
    {
        return view('kalkulator/zodiac', $this->getBaseData());
    }
    
    public function kalkulatorMagicWheel()
    {
        return view('kalkulator/magic_wheel', $this->getBaseData());
    }
    
    public function kalkulatorWinrate()
    {
        return view('kalkulator/winrate', $this->getBaseData());
    }
    
    public function bantuan()
    {
        $bantuanModel = new \App\Models\BantuanModel();
        $baseData = $this->getBaseData();
        $baseData['bantuan'] = $bantuanModel->orderBy('id', 'ASC')->findAll();
        
        return view('bantuan', $baseData);
    }
    
    public function privacyPolicy()
    {
        return view('privacy_policy', $this->getBaseData());
    }

    public function termsConditions()
    {
        return view('terms_conditions', $this->getBaseData());
    }
    
    private function getBaseData()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }

        $bannerModel = new \App\Models\BannerModel();
        $popUp = $bannerModel->where('tipe', 'popup')->first();
        
        return [
            'web' => $this->getSettingsData(),
            'userLogin' => $userLogin,
            'user' => $user,
            'popUp' => $popUp,
        ];
    }
    
    public function buy($slug)
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        $userRole = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
            $userRole = $user['role'];
        } else {
            $user = null;
        }
        
        $gamesModel = new GamesModel();
        $games = $gamesModel->where('slug', $slug)->first();
        
        if (empty($games)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        
        $produkModel = new ProdukModel();
        $produk = $produkModel->where('brand', $games['brand'])
                             ->where('status', 'aktif')
                             ->orderBy('harga_provider', 'ASC')
                             ->findAll();
        
        foreach ($produk as &$p) {
            $basePrice = $p['harga_jual'];
            
            // Calculate discounted price based on user role
            switch ($userRole) {
                case 'Basic':
                    $p['harga'] = ($p['harga_basic'] > 0) ? $p['harga_basic'] : ceil($basePrice * (1 - 0.01)); 
                    break;
                case 'Silver':
                    $p['harga'] = ($p['harga_silver'] ?? 0 > 0) ? $p['harga_silver'] : ceil($basePrice * (1 - 0.02)); 
                    break;
                case 'Gold':
                    $p['harga'] = ($p['harga_gold'] > 0) ? $p['harga_gold'] : ceil($basePrice * (1 - 0.04)); 
                    break;
                case 'Platinum':
                case 'admin':
                case 'Admin':
                    $p['harga'] = ($p['harga_platinum'] > 0) ? $p['harga_platinum'] : ceil($basePrice * (1 - 0.14)); 
                    break;
                default:
                    $p['harga'] = $basePrice; // No discount for guest
                    break;
            }

            // Round down if needed
            $p['harga'] = ceil($p['harga']);

            // Special logic for Flash Sale if needed (optional, keeping current structure)
            if ($p['sts_flash_sale'] == 'Ya') {
                $p['harga'] = $p['harga_fs']; // Flash sale overwrites tier prices if set
            }
        }
        
        $metodeModel = new MetodePembayaranModel();
        $metode = $metodeModel->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $testimoniModel = new TestimoniModel();
        $testimoniByGame = $testimoniModel->where('game', $games['nama'])->findAll();
        $rating_game = 0;
        $satisfied_game = 0;
        $star_counts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        if (count($testimoniByGame) > 0) {
             $rating_game = round(array_sum(array_column($testimoniByGame, 'rating')) / count($testimoniByGame), 1);
             $satisfied_game = round((count(array_filter($testimoniByGame, function($t){ return $t['rating'] >= 4; })) / count($testimoniByGame)) * 100, 2);
             foreach($testimoniByGame as $t) {
                 if (isset($star_counts[$t['rating']])) $star_counts[$t['rating']]++;
             }
        } else {
            // Default stats for new games to look encouraging but accurate
            $rating_game = 0;
            $satisfied_game = 0;
        }

        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'games' => $games,
            'produk' => $produk,
            'metode' => $metode,
            'testimoni' => $testimoniByGame, // Limit to relevant game
            'rating_game' => $rating_game,
            'satisfied_game' => $satisfied_game,
            'total_reviews_game' => count($testimoniByGame),
            'star_counts' => $star_counts,
        ];
    
        return view('buy', $data);
    }
    
    public function invoice($orderID)
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $pembelianModel = new PembelianModel();
        $invoice = $pembelianModel->where('order_id', $orderID)->first();
        
        $gamesModel = new GamesModel();
        $games = $gamesModel->where('brand', $invoice['games'])->first();
    
        if ($invoice) {
            $settings = $this->getSettingsData();
            $web = $settings;

            $testimoniModel = new \App\Models\TestimoniModel();
            $isReviewed = $testimoniModel->where('order_id', $orderID)->first() ? true : false;
    
            $data = [
                'web' => $web,
                'userLogin' => $userLogin,
                'user' => $user,
                'invoice' => $invoice,
                'games' => $games,
                'isReviewed' => $isReviewed,
            ];
    
            return view('invoice', $data);
        } else {
            throw PageNotFoundException::forPageNotFound();
        }
    }
    
    public function history()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $pembelianModel = new PembelianModel();
        $newTransaksi = $pembelianModel->orderBy('id', 'DESC')->limit(10)->findAll();
        
        if (count($newTransaksi) > 10) {
            $newTransaksi = array_slice($newTransaksi, 0, 10);
        }
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'newTransaksi' => $newTransaksi,
        ];

        return view('history', $data);
    }
    
    public function getLatestTransactions()
    {
        $pembelianModel = new PembelianModel();
        $newTransaksi = $pembelianModel->orderBy('id', 'DESC')->limit(10)->findAll();
        
        if (count($newTransaksi) > 10) {
            $newTransaksi = array_slice($newTransaksi, 0, 10);
        }
        
        echo json_encode($newTransaksi);
    }
    
    public function getOrderDetails()
    {
        $orderID = $this->request->getVar('order_id');
        
        if (empty($orderID) || (!is_numeric($orderID) && !is_string($orderID))) {
            return $this->response->setJSON(['success' => false, 'message' => 'OrderID pesanan tidak valid.']);
        }

        $pembelianModel = new PembelianModel();
        $invoice = $pembelianModel->where('order_id', $orderID)->first();

        if ($invoice) {
            return $this->response->setJSON(['success' => true, 'invoice' => $invoice]);
        } else {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
        }
    }
    
    public function searchGames()
    {
        $gamesModel = new GamesModel();
        $keyword = $this->request->getPost('keyword');
        $data['results'] = $gamesModel->searchGamesIndex($keyword);
    
        return $this->response->setJSON($data);
    }
    
    public function kontak()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $kontakModel = new KontakModel();
        $kontak = $kontakModel->first();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'kontak' => $kontak,
        ];

        return view('kontak', $data);
    }
    
    public function berita($slug)
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        $userRole = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
            $userRole = $user['role'];
        } else {
            $user = null;
        }
        
        $beritaModel = new BeritaModel();
        $berita = $beritaModel->where('slug', $slug)->first();
        
        if (empty($berita)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException();
        }
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'berita' => $berita,
        ];
    
        return view('detail_berita', $data);
    }
    
    public function apiDocs()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
        } else {
            $user = null;
        }
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
        ];

        return view('api-docs', $data);
    }
    
    public function service()
    {
        $userLogin = $this->session->has('isLogin');
        $username = '';
        $userRole = '';
        
        if ($userLogin) {
            $username = $this->session->get('username');
            $user = $this->userModel->where('username', $username)->first();
            $userRole = $user['role'];
        } else {
            $user = null;
        }
        
        $gamesModel = new GamesModel();
        $games = $gamesModel->findAll();

        $produkModel = new ProdukModel();
        $produk = $produkModel->findAll();
        
        $settings = $this->getSettingsData();
        $web = $settings;
        
        $data = [
            'web' => $web,
            'userLogin' => $userLogin,
            'user' => $user,
            'games' => $games,
            'produk' => $produk,
        ];
    
        return view('service', $data);
    }
    
    public function reseller()
    {
        $resellerLevelModel = new \App\Models\ResellerLevelModel();
        $baseData = $this->getBaseData();
        $baseData['levels'] = $resellerLevelModel->findAll();
        
        return view('reseller', $baseData);
    }

    public function getMyService()
    {
        $brand = $this->request->getVar('brand');
        if (empty($brand)) {
            return $this->response->setJSON([]);
        }
        $produkModel = new \App\Models\ProdukModel();
        $produk = $produkModel->where('brand', $brand)
                           ->where('status', 'aktif')
                           ->orderBy('harga_provider', 'ASC')
                           ->findAll();
        return $this->response->setJSON($produk);
    }
    
    public function testimoni()
    {
        $testimoniModel = new TestimoniModel();
        $data = $this->getBaseData();
        $data['testimoni'] = $testimoniModel->orderBy('id', 'DESC')->findAll();
        
        return view('admin/testimoni', $data);
    }
}