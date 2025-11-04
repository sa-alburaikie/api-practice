<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Traits\GeneralTrait;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoriesController extends Controller
{
    use GeneralTrait;
    public function index()
    {
        $categories = Category::select('id', 'name_' . $this->getCurrentLang() . ' as name')->get();

        return response()->json($categories);
    }

    public function getCategoryById(Request $request)
    {
        $category = Category::select('id', 'name_' . app()->getLocale() . ' as name')->find($request->id);
        if (!$category) {
            return $this->returnError('001', 'هذا القسم غير موجود');
        }
        return $this->returnData('category', $category);
        //    return response() -> json($category);
    }

    public function changeStatus(Request $request)
    {
        //validation
        Category::where('id',$request ->id)-> update(['active' => $request -> active]);
        return $this -> returnSuccessMessage('تم تغيير الحاجة بنجاح');
    }

    public function create(Request $request){
        $category = Category::create([
            'name_ar' => $request -> name_ar,
            'name_en' => $request -> name_en
        ]);

        if(!$category){
            return $this -> returnError('','error');
        }
        return $this -> returnSuccessMessage('added successfully');
    }

    public function update(Request $request){
        $category = Category::where('id',$request -> id) -> update([
            'name_ar' => $request -> name_ar,
            'name_en' => $request -> name_en,
        ]);
        if($category){
            return $this -> returnSuccessMessage('Updated Successfully');
        } 
        return $this -> returnError('','error');
    }

    public function delete(Request $request){
        $category = Category::find($request -> id);
        if($category){
            $category -> delete();
            return $this -> returnSuccessMessage('Deleted successfully');
        }
        return $this -> returnError('','error');
    }

}
