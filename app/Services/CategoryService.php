<?php
namespace App\Services;
use App\Models\Category;
use DataTables;

class CategoryService{

    public function getCategory($categoryId){
       return Category::findOrFail($categoryId);
    }

    public function categoryDataService($request){
         if ($request->ajax()) {
            $data = Category::get();
            return Datatables::of($data)
                    ->addIndexColumn()
                    ->addColumn('action', function($data){
                        $statusBtn = '';
                        if($data->status == 1){
                             $statusBtn = '<a href="javascript:void(0)" id="status-' . $data->id . '" onclick="categoryInactive(' . $data->id . ')" data-status-route="' . route('inactive-category', $data->id) . '" data-toggle="tooltip" title="Disapprove" class="edit btn btn-primary btn-sm"><i class="fa fa-unlock" aria-hidden="true"></i></a>';
                        }elseif($data->status == 0){
                             $statusBtn = '<a href="javascript:void(0)" id="status-' . $data->id . '" onclick="categoryActive(' . $data->id . ')" data-status-route="' . route('active-category', $data->id) . '" data-toggle="tooltip" title="Approve" class="edit btn btn-danger btn-sm"><i class="fa fa-lock" aria-hidden="true"></i></a>';
                        }
                       
                        $editBtn = '<a href="javascript:void(0)" id="edit-' . $data->id . '" title="Edit" data-edit-route="' . route('edit-category', $data->id) . '" data-update-route="' . route('update-category', $data->id) . '" onclick="categoryEdit(' . $data->id . ')"  class="btn btn-success btn-sm"><i class="fa fa-edit"></i></a> ';
                        
                        $deleteBtn = '<a href="javascript:void(0)" class="edit btn btn-danger btn-sm" id="delt-' . $data->id . '" title="Delete" data-delete-route="' . route('delete-category', $data->id) . '" onclick="categoryDelete(' . $data->id . ')"><i class="fa fa-trash" aria-hidden="true"></i></a>';

                        
                        return $statusBtn.' '.$editBtn.' '.$deleteBtn;
                    })
                    ->rawColumns(['action'])
                    ->make(true);
        }
    }


}
