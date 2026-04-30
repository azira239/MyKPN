<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrgController extends Controller
{
    public function index()
    {
        return view('organization.indexOrg');
    }

    public function tree(Request $request)
    {
        $agensi = DB::table('agensi')
            ->select('id', 'agensi', 'status_agensi')
            ->orderBy('id', 'asc')
            ->get();

        $bahagian = DB::table('bahagian')
            ->select('id', 'bahagian', 'agensi_id', 'status_bahagian', 'susunan_bahagian')
            ->orderByRaw('COALESCE(susunan_bahagian, 9999) ASC')
            ->orderBy('bahagian')
            ->get();

        $seksyen = DB::table('seksyen')
            ->select('id_seksyen', 'seksyen', 'bahagian_id', 'status_seksyen')
            ->orderBy('seksyen')
            ->get();

        $cawangan = DB::table('cawangan')
            ->select('id_cawangan', 'cawangan', 'id_seksyen', 'status_cawangan')
            ->orderBy('cawangan')
            ->get();

        $nodes = [];

        $nodes[] = [
            'id' => 'root',
            'parent' => '#',
            'text' => 'Struktur Organisasi',
            'type' => 'root',
            'state' => ['opened' => true],
            'data' => ['status' => 1],
        ];

        foreach ($agensi as $a) {
            $nodes[] = [
                'id' => 'k_' . $a->id,
                'parent' => 'root',
                'text' => $a->agensi,
                'type' => 'kementerian',
                'state' => ['opened' => true],
                'data' => [
                    'entity_id' => (int)$a->id,
                    'status' => (int)$a->status_agensi,
                ],
            ];
        }

        foreach ($bahagian as $b) {
            $nodes[] = [
                'id' => 'b_' . $b->id,
                'parent' => 'k_' . $b->agensi_id,
                'text' => $b->bahagian,
                'type' => 'bahagian',
                'data' => [
                    'entity_id' => (int)$b->id,
                    'status' => (int)$b->status_bahagian,
                ],
            ];
        }

        foreach ($seksyen as $s) {
            $nodes[] = [
                'id' => 's_' . $s->id_seksyen,
                'parent' => 'b_' . $s->bahagian_id,
                'text' => $s->seksyen,
                'type' => 'seksyen',
                'data' => [
                    'entity_id' => (int)$s->id_seksyen,
                    'status' => (int)$s->status_seksyen,
                ],
            ];
        }

        foreach ($cawangan as $c) {
            $nodes[] = [
                'id' => 'c_' . $c->id_cawangan,
                'parent' => 's_' . $c->id_seksyen,
                'text' => $c->cawangan,
                'type' => 'cawangan',
                'data' => [
                    'entity_id' => (int)$c->id_cawangan,
                    'status' => (int)$c->status_cawangan,
                ],
            ];
        }

        return response()->json($nodes);
    }
}
