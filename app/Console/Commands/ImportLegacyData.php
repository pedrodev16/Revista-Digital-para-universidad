<?php
namespace App\Console\Commands;

use App\Models\{Campus,Category,Post,Program,User};
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportLegacyData extends Command
{
    protected $signature='revista:import-legacy {--images= : Ruta de la carpeta public/img del sistema anterior}';
    protected $description='Importa categorías, sedes, programas y noticias desde la base MySQL anterior.';

    public function handle(): int
    {
        $source=DB::connection('legacy'); $schema=$source->getSchemaBuilder();
        foreach(['NOTICES','categorias','aldeas','pnf'] as $table) if(!$schema->hasTable($table)) { $this->error("No existe la tabla origen {$table}. Revisa LEGACY_DB_* en .env."); return self::FAILURE; }
        $author=User::first(); if(!$author) { $this->error('Crea la cuenta administrativa con php artisan db:seed antes de importar.'); return self::FAILURE; }
        $categoryMap=[]; foreach($source->table('categorias')->get() as $row) { $name=$row->nombre_cat; if(!$name) continue; $category=Category::firstOrCreate(['name'=>$name],['slug'=>$this->uniqueSlug(Category::class,$name)]); $categoryMap[$row->id]=$category->id; }
        $campusMap=[]; foreach($source->table('aldeas')->get() as $row) { $name=$row->nombre_aldea; if(!$name || mb_strtolower(trim($name))==='todos') continue; $campus=Campus::firstOrCreate(['name'=>$name],['slug'=>$this->uniqueSlug(Campus::class,$name)]); $campusMap[$row->id]=$campus->id; }
        $programMap=[]; foreach($source->table('pnf')->get() as $row) { $name=$row->nombre_pnf; if(!$name || mb_strtolower(trim($name))==='todos') continue; $program=Program::firstOrCreate(['name'=>$name],['slug'=>$this->uniqueSlug(Program::class,$name)]); $programMap[$row->id]=$program->id; }
        $imageDir=$this->option('images') ?: base_path('../public/img'); $count=0;
        foreach($source->table('NOTICES')->orderBy('ID')->get() as $row) {
            $body=(string)($row->DESCRIPTION ?? ''); $title=trim((string)($row->TITLE ?? '')) ?: 'Publicación importada '.$row->ID;
            $attrs=['category_id'=>$categoryMap[$row->SECTION ?? ''] ?? null,'campus_id'=>$campusMap[$row->aldea ?? ''] ?? null,'program_id'=>$programMap[$row->pnf ?? ''] ?? null,'user_id'=>$author->id,'title'=>$title,'excerpt'=>Str::limit(trim(strip_tags($body)),450),'body'=>$body,'status'=>($row->STATUS ?? '')==='F'?'archived':'published','published_at'=>!empty($row->DATE)?$row->DATE:now()];
            $base=Str::slug($title) ?: 'publicacion-'.$row->ID; $slug=$base.'-'.$row->ID; $attrs['slug']=$slug;
            if(!empty($row->IMAGE)) { $path=realpath($imageDir.DIRECTORY_SEPARATOR.basename($row->IMAGE)); if($path && is_file($path)) { $target='legacy/'.basename($path); Storage::disk('public')->put($target,file_get_contents($path)); $attrs['image_path']=$target; } }
            Post::updateOrCreate(['slug'=>$slug],$attrs); $count++;
        }
        $this->info("Importación lista: {$count} noticias procesadas, con categorías, sedes, programas e imágenes locales disponibles.");
        $this->warn('Las imágenes cargadas desde URLs remotas dentro del HTML no se descargan; comprueba esos enlaces antes de apagar el sitio anterior.');
        return self::SUCCESS;
    }

    private function uniqueSlug(string $model,string $name): string { $base=Str::slug($name) ?: 'catalogo'; $slug=$base; $i=2; while($model::where('slug',$slug)->exists()) $slug=$base.'-'.$i++; return $slug; }
}
