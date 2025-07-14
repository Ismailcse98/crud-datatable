<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Services\{CategoryService};
use App\Dao\{CategoryDao};

class CategoryController extends Controller
{
    protected $categoryService;
    protected $categoryDao;

    public function __construct()
    {
        $this->categoryService = new CategoryService();
        $this->categoryDao = new CategoryDao();
    }

    public function index(){
        return view('category.category');
    }

    public function categoryDataService(Request $request){
       return $this->categoryService->categoryDataService($request);
    }

    public function addCategory(){
        return view('category.add')->render(); 
    }

    public function saveCategory(Request $request){
       return $this->categoryDao->saveCategory($request);
    }

    public function editCategory($categoryId){
        $category = $this->categoryService->getCategory($categoryId);
        return view('category.edit', compact('category'))->render(); 
    }

    public function updateCategory(Request $request, $categoryId){
        return $this->categoryDao->updateCategory($request, $categoryId);
    }

    public function activeCategory($categoryId){
        return $this->categoryDao->activeCategory($categoryId);
    }

    public function inactiveCategory($categoryId){
        return $this->categoryDao->inactiveCategory($categoryId);
    }

    public function deleteCategory($categoryId){
        return $this->categoryDao->deleteCategory($categoryId);
    }



}
