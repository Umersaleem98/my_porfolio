<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\File;

class Content extends Controller
{
    private function fields(): array
    {
        return json_decode(file_get_contents(resource_path('content.json')),true,512,JSON_THROW_ON_ERROR);
    }

    private function values(bool $draft): array
    {
        $values=DB::table('content')->pluck($draft?'draft':'published','field')->all();
        $result=[];
        foreach ($this->fields() as $group) {
            foreach ($group as $id=>$field) $result[$id]=$values[$id]??$field['value'];
        }
        return $result;
    }

    public function home(Request $request)
    {
        $preview=$request->is('admin/preview');
        return response()->view('welcome',['copy'=>$this->values($preview),'preview'=>$preview])
            ->header('Cache-Control','private, no-store');
    }

    public function edit(string $section='hero')
    {
        $sections=$this->fields();
        abort_unless(isset($sections[$section]),404);
        return view('portal.content',['sections'=>$sections,'section'=>$section,
            'copy'=>$this->values(true),'published'=>$this->values(false)]);
    }

    public function save(Request $request,string $section)
    {
        $fields=$this->fields()[$section]??null;
        abort_unless($fields,404);
        $rules=[];
        foreach ($fields as $id=>$field) {
            $rules[$id]=match($field['type']) {
                'image'=>['nullable',File::image()->max(3072),'mimes:jpg,jpeg,webp,png','dimensions:max_width=5000,max_height=5000'],
                'cv'=>['nullable','file','mimes:pdf','max:5120'],
                'link'=>['required','string','max:1500','regex:~^(https://[^\s/]+[^\s]*|mailto:[\w.+-]+@[\w.-]+|tel:\+?[\d -]+)$~iD'],
                default=>['required','string','max:4000'],
            };
        }
        $values=$request->validate($rules);
        $current=$this->values(true);
        $rows=[];
        foreach ($fields as $id=>$field) {
            $value=$values[$id]??null;
            if ($request->boolean('restore_'.$id)) $value=$field['value'];
            elseif ($request->hasFile($id)) {
                $file=$request->file($id);
                $name=bin2hex(random_bytes(20)).'.'.($field['type']==='cv'?'pdf':$file->extension());
                $file->move(storage_path('app/portfolio'),$name);
                $value='/media/'.$name;
            }
            if ($value===null || $current[$id]===$value) continue;
            $rows[]=['field'=>$id,'draft'=>$value,'created_at'=>now(),'updated_at'=>now()];
        }
        if ($rows) DB::table('content')->upsert($rows,['field'],['draft','updated_at']);
        return redirect('/admin/content/'.$section)->with('ok','Draft saved. Preview your changes before publishing.');
    }

    public function publish()
    {
        DB::table('content')->update(['published'=>DB::raw('draft'),'updated_at'=>now()]);
        return back()->with('ok','The latest draft is live.');
    }

    public function media(string $file)
    {
        abort_unless(preg_match('/^[a-f0-9]{40}\.(jpg|jpeg|png|webp|pdf)$/D',$file),404);
        $path=storage_path('app/portfolio/'.$file);
        abort_unless(is_file($path),404);
        if (str_ends_with($file,'.pdf')) return response()->download($path,'Umer-Saleem-CV.pdf');
        return response()->file($path,['X-Content-Type-Options'=>'nosniff','Content-Security-Policy'=>"default-src 'none'"]);
    }
}