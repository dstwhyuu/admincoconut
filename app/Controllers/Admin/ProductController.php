<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel; 
use App\Models\CategoryModel; 
use CodeIgniter\Model;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $clientModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();

        // Model Kategori (On-the-fly)
        $this->categoryModel = new class extends Model {
            protected $table = 'categories';
            protected $primaryKey = 'id';
            protected $allowedFields = ['category_name'];
            protected $useSoftDeletes = true;
            protected $useTimestamps = true;
        };

        $this->clientModel = new class extends Model {
            protected $table = 'clients';
            protected $primaryKey = 'id_client';
            protected $allowedFields = ['nama_client'];
        };
    }

    public function index()
    {
        if ($this->request->isAJAX()) {
            return $this->data();
        }
        return view('app/admin/product_list');
    }

    public function data()
    {
        // 1. Query Produk
        $products = $this->productModel
            ->select('products.*, categories.category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->where('products.deleted_at', null)
            ->orderBy('products.id_product', 'DESC')
            ->findAll();

        // 2. Format URL Gambar (Tanpa join harga khusus lagi)
        foreach ($products as &$p) {
            $p['image_url'] = !empty($p['image']) ? base_url('uploads/products/' . $p['image']) : null;
        }

        // 3. Ambil Kategori
        $categories = $this->categoryModel->orderBy('id', 'DESC')->findAll();

        return $this->response->setJSON([
            'products' => $products,
            'categories' => $categories,
            'clients' => $this->clientModel->findAll()
        ]);
    }

    public function add()
    {
        if (!$this->validate([
            'nama_product'        => 'required',
            'harga_beli_supplier' => 'required|numeric',
            'price_regular'       => 'required|numeric',
            'price_event'         => 'required|numeric',
            'category_id'         => 'required', 
            'photo'               => 'is_image[photo]|max_size[photo,5120]'
        ])) {
            return $this->response->setStatusCode(400)->setJSON([
                'message' => 'Validasi gagal',
                'errors' => $this->validator->getErrors()
            ]);
        }

        $imgName = null;
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $imgName = $photo->getRandomName();
            $photo->move('uploads/products', $imgName);
        }

        $data = [
            'nama_product'        => $this->request->getPost('nama_product'),
            'category_id'         => $this->request->getPost('category_id'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
            'harga_beli_supplier' => $this->request->getPost('harga_beli_supplier'),
            'price_regular'       => $this->request->getPost('price_regular'),
            'price_event'         => $this->request->getPost('price_event'),            
            'image'               => $imgName
        ];
        
        $this->productModel->insert($data);

        return $this->response->setJSON(['message' => 'Produk berhasil ditambahkan']);
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) return $this->response->setStatusCode(404)->setJSON(['message' => 'Produk tidak ditemukan']);

        $imgName = $product['image'];
        $photo = $this->request->getFile('photo');
        if ($photo && $photo->isValid() && !$photo->hasMoved()) {
            $imgName = $photo->getRandomName();
            $photo->move('uploads/products', $imgName);
            if ($product['image'] && file_exists('uploads/products/' . $product['image'])) {
                unlink('uploads/products/' . $product['image']);
            }
        }

        $this->productModel->update($id, [
            'nama_product'        => $this->request->getPost('nama_product'),
            'category_id'         => $this->request->getPost('category_id'),
            'deskripsi'           => $this->request->getPost('deskripsi'),
            'harga_beli_supplier' => $this->request->getPost('harga_beli_supplier'),
            'price_regular'       => $this->request->getPost('price_regular'),
            'price_event'         => $this->request->getPost('price_event'),
            
            'image'               => $imgName
        ]);

        return $this->response->setJSON(['message' => 'Produk diperbarui']);
    }

    public function delete($id)
    {
        $this->productModel->delete($id);
        return $this->response->setJSON(['message' => 'Produk dihapus']);
    }

    public function addCategory()
    {
        $this->categoryModel->save(['category_name' => $this->request->getPost('category_name')]);
        return $this->response->setJSON(['message' => 'Kategori ditambahkan']);
    }   

    public function updateCategory($id)
    {
        $categoryName = $this->request->getPost('category_name');

        if (empty($categoryName)) {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'Nama kategori wajib diisi']);
        }

        $saved = $this->categoryModel->save([
            'id' => $id, 
            'category_name' => $categoryName
        ]);

        if ($saved) {
            return $this->response->setJSON(['message' => 'Kategori berhasil diperbarui']);
        } else {
            return $this->response->setStatusCode(500)->setJSON(['message' => 'Gagal update database']);
        }
    }

    public function deleteCategory($id)
    {
        $this->categoryModel->delete($id);
        return $this->response->setJSON(['message' => 'Kategori dihapus']);
    }

    // --- FITUR SAMPAH (TRASH) ---

    // 1. Ambil Data Sampah
    public function trashData()
    {
        $products = $this->productModel->onlyDeleted()
            ->select('products.*, categories.category_name')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->findAll();

        foreach ($products as &$p) {
            $p['image_url'] = !empty($p['image']) 
                ? base_url('uploads/products/' . $p['image']) 
                : null;
        }

        return $this->response->setJSON([
            'products' => $products,
            'categories' => [],
            'clients' => []
        ]);
    }

    // 2. Pulihkan Produk (Restore)
    public function restore($id = null)
    {
        if ($id) {
            $this->productModel->db->table('products')
                ->where('id_product', $id) 
                ->update(['deleted_at' => null]);
            
            return $this->response->setJSON(['message' => 'Produk berhasil dipulihkan']);
        }
        return $this->response->setStatusCode(400);
    }

    // 3. Hapus Permanen (Force Delete)
    public function forceDelete($id = null)
    {
        if ($id) {
            $this->productModel->db->table('products')
                ->where('id_product', $id)
                ->delete();
                
            return $this->response->setJSON(['message' => 'Produk dihapus permanen']);
        }
        return $this->response->setStatusCode(400);
    }

    // --- FITUR SAMPAH KATEGORI (SOFT DELETE) ---

    public function trashCategoryData()
    {
        $categories = $this->categoryModel->onlyDeleted()->findAll();
        return $this->response->setJSON([
            'categories' => $categories
        ]);
    }

    public function restoreCategory($id = null)
    {
        if ($id) {
            $this->categoryModel->db->table('categories')
                ->where('id', $id)
                ->update(['deleted_at' => null]);
                
            return $this->response->setJSON(['message' => 'Kategori berhasil dipulihkan']);
        }
        return $this->response->setStatusCode(400);
    }

    public function forceDeleteCategory($id = null)
    {
        if ($id) {
            $this->categoryModel->db->table('categories')
                ->where('id', $id)
                ->delete();
                
            return $this->response->setJSON(['message' => 'Kategori dihapus permanen']);
        }
        return $this->response->setStatusCode(400);
    }

   // --- BULK ACTION PRODUK ---
   public function restoreMultipleProduct()
   {
       $data = $this->request->getJSON();
       if (!empty($data->ids)) {
           $this->productModel->builder()
                ->whereIn('id_product', $data->ids)
                ->update(['deleted_at' => null]);
                
           return $this->response->setJSON(['message' => count($data->ids) . ' produk berhasil dipulihkan']);
       }
       return $this->response->setStatusCode(400)->setJSON(['message' => 'Gagal: Tidak ada ID yang dikirim']);
   }

   public function forceDeleteMultipleProduct()
   {
       $data = $this->request->getJSON();
       if (!empty($data->ids)) {
           $this->productModel->builder()
                ->whereIn('id_product', $data->ids)
                ->delete();
                
           return $this->response->setJSON(['message' => count($data->ids) . ' produk dihapus permanen']);
       }
       return $this->response->setStatusCode(400)->setJSON(['message' => 'Gagal: Tidak ada ID yang dikirim']);
   }

   // --- BULK ACTION KATEGORI ---
   public function restoreMultipleCategory()
   {
       $data = $this->request->getJSON();
       if (!empty($data->ids)) {
           $this->categoryModel->builder()
                ->whereIn('id', $data->ids)
                ->update(['deleted_at' => null]);
                
           return $this->response->setJSON(['message' => count($data->ids) . ' kategori berhasil dipulihkan']);
       }
       return $this->response->setStatusCode(400)->setJSON(['message' => 'Gagal: Tidak ada ID yang dikirim']);
   }

   public function forceDeleteMultipleCategory()
   {
       $data = $this->request->getJSON();
       if (!empty($data->ids)) {
           $this->categoryModel->builder()
                ->whereIn('id', $data->ids)
                ->delete();
                
           return $this->response->setJSON(['message' => count($data->ids) . ' kategori dihapus permanen']);
       }
       return $this->response->setStatusCode(400)->setJSON(['message' => 'Gagal: Tidak ada ID yang dikirim']);
   }
}