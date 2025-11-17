<?php namespace Rw\Impulsabalears\Models;

use Carbon\Carbon;
use Model;
use RainLab\User\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use \October\Rain\Database\Traits\Hashable;

/**
 * Model
 */

class ImportMediaPosts extends \Backend\Models\ImportModel
{
    /**
     * @var array The rules to be applied to the data.
     */
    public $rules = [];

    public function __construct()
    {
        parent::__construct();
        //  BackendMenu::setContext('RainLab.User', 'user', 'pagess');
    }

    public function importData($results, $sessionKey = null)
    {
        foreach ($results as $row => $data) {
            try {
//                dd($data);
                $exist = MediaPost::where('title', $data['title'])->whereHas('media', function ($query) use ($data) {
                    $query->where('name', 'like', $data['media']);
                })->first();

                if (!$exist) {
                    $post = new MediaPost();

                    $classification = MediaClassification::where('name', $data['classification'])->first();
                    $post->classification_id = $classification->id;

                    if ($data['type'] == 'Premsa') {
                        $type = MediaType::where('name', 'Prensa')->first();
                    } elseif ($data['type'] == 'Televisió') {
                        $type = MediaType::where('name', 'TV')->first();
                    } elseif ($data['type'] == 'Ràdio') {
                        $type = MediaType::where('name', 'Radio')->first();
                    } else {
                        $type = MediaType::where('name', $data['type'])->first();
                    }
                    $post->type_id = $type->id;

                    $media = Media::where('name', $data['media'])->first();
                    if (!$media) {
                      $media = new Media();
                      $media->name = $data['media'];
                      $media->save();
                    }
                    $post->media_id = $media->id;
                    if (isset($data['title'])) {
                        $post->title = $data['title'];
                    }
                    if (isset($data['author'])) {
                        $post->author = $data['author'];
                    }
                    if (isset($data['link'])) {
                        $post->link = $data['link'];
                    }
                    if (isset($data['timing'])) {
                        $post->timing = $data['timing'];
                    }
                    if (isset($data['published_at'])) {
                        $arrayDate = explode('/', $data['published_at']);
                        $published_at = [
                            $arrayDate[2],
                            $arrayDate[0],
                            $arrayDate[1]
                        ];
                        $published_at = implode('-', $published_at);

                        $post->published_at = $published_at;
                    }
                    $post->save();
                } else {
                    $classification = MediaClassification::where('name', $data['classification'])->first();
                    $exist->classification_id = $classification->id;

                    if ($data['type'] == 'Premsa') {
                        $type = MediaType::where('name', 'Prensa')->first();
                    } elseif ($data['type'] == 'Televisió') {
                        $type = MediaType::where('name', 'TV')->first();
                    } elseif ($data['type'] == 'Ràdio') {
                        $type = MediaType::where('name', 'Radio')->first();
                    } else {
                        $type = MediaType::where('name', $data['type'])->first();
                    }
                    $exist->type_id = $type->id;

                    $media = Media::where('name', $data['media'])->first();
                    if (!$media) {
                        $media = new Media();
                        $media->name = $data['media'];
                        $media->save();
                    }
                    $exist->media_id = $media->id;
                    if (isset($data['title'])) {
                        $exist->title = $data['title'];
                    }
                    if (isset($data['author'])) {
                        $exist->author = $data['author'];
                    }
                    if (isset($data['link'])) {
                        $exist->link = $data['link'];
                    }
                    if (isset($data['timing'])) {
                        $exist->timing = $data['timing'];
                    }
                    if (isset($data['published_at'])) {
                        $arrayDate = explode('/', $data['published_at']);
                        $published_at = [
                            $arrayDate[2],
                            $arrayDate[0],
                            $arrayDate[1]
                        ];
                        $published_at = implode('-', $published_at);

                        $exist->published_at = $published_at;
                    }
                    $exist->save();
                }

                $this->logUpdated();
            }
            catch (\Exception $ex) {
                Log::error( ' error ' .$ex->getMessage());

                $this->logError($row, $ex->getMessage());
            }
        }


    }
}
