<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\File;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;
class SettingController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:admin_browse_setting']);
       
    }
    public function setting(){
        $setting = Setting::pluck('value', 'key')->toArray();
        return view('admin.setting', get_defined_vars());
    }

    public function settingUpdate(Request $request){
        $setting = $request->except('_token');
        foreach ($setting as $key => $value) {
            if (empty($value))
                continue;
            $set = Setting::where('key', $key)->first() ?: new Setting();
            $set->key = $key;
            $set->value = $value;
            $set->save();

            if ($request->hasFile($key)) {
                $existing = Setting::where('key', '=', $key)->first();
                if ($existing) {
                    $ex_path = "uploads/cms/".$existing->setting;
                    if (File::exists($ex_path)) {
                        File::delete($ex_path);
                    }
             
              $string = mt_rand(300000, 400000);
              $image = $request->file($key);
              $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
              $img = Image::make($image);
            //   $filePath = 'uploads/cms/'. $name;
            //   Storage::disk('s3')->put($filePath, file_get_contents($image));
               $image_name = $img->save('uploads/cms'.'/'.$name, 20);
              Setting::where('key', '=', $key)->update([
                'value' => "uploads/cms/".$name
            ]);

                }
            }
        }
        return redirect()->back()->with('message', 'The settings has been updated.');
    }
}
