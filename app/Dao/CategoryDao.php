<?php
namespace App\Dao;
use App\Models\Category;

class CategoryDao{

    public function saveCategory($request){
        $title  = $request->input('title');

        Category::create([
            'title'      => $title
        ]);
        
        return response(['status' => true, 'message'=>'Category created successfully', 'title'=>'success'], 200);
    }

    private function getCategory($categoryId){
        return Category::findOrFail($categoryId); 
    }

    public function updateCategory($request, $categoryId){
        $title    = $request->input('title');

        $this->getCategory($categoryId)->update([
            'title'  => $title,
        ]);
        return response(['status' => true, 'message'=>'Category updated successfully', 'title'=>'success'], 200);
    }

    public function activeCategory($categoryId){
         try {
            $this->getCategory($categoryId)->update([
                'status' => 1,
            ]);
            return response(['status' => true, 'message'=>'Category active successfully', 'title'=>'success'], 200);
        } catch (\Execption $e) {
            return response(['status' => false, 'message'=>$e->getMessage(), 'title'=>'error'], 300);
        }
    }

    public function inactiveCategory($categoryId){
         try {
            $this->getCategory($categoryId)->update([
                'status' => 0,
            ]);
            return response(['status' => true, 'message'=>'Category inactive successfully', 'title'=>'success'], 200);
        } catch (\Execption $e) {
            return response(['status' => false, 'message'=>$e->getMessage(), 'title'=>'error'], 300);
        }
    }

    public function deleteCategory($categoryId){
        try {
            $this->getCategory($categoryId)->delete();
            return response(['status' => true, 'message'=>'Category deleted successfully', 'title'=>'success'], 200);
        } catch (\Execption $e) {
            return response(['status' => false, 'message'=>$e->getMessage(), 'title'=>'error'], 300);
        }
    }




}