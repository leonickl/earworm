<?php

namespace App\Import;

use PXP\Ds\Vector;
use App\Models\NavidromeItem;
use PXP\Data\DB;

class Navidrome extends Import
{
    private DB $navidromeDB;

    public function __construct()
    {
        $this->navidromeDB = DB::init(config('navidrome-database-file'));
    }
    
    #[\Override]
    protected function model(): string
    {
        return NavidromeItem::class;
    }

    private function items(): Vector
    {
        return $this->navidromeDB
            ->select('select media_file.title, media_file.artist, media_file.duration, scrobbles.submission_time '.
                'from scrobbles left join media_file on scrobbles.media_file_id = media_file.id '.
                'where user_id = ?', [config('navidrome-user-id')]);
    }

    #[\Override]
    protected function process(): Vector
    {
        return $this->items()
            ->map(fn ($item) => NavidromeItem::new(
                time: date("Y-m-d\TH:i:s\Z", $item->submission_time),
                duration: (int)($item->duration * 1000),
                title: $item->title,
                artist: $item->artist,
            ));
    }
}
