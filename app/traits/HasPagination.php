<?php

namespace App\Traits;

trait HasPagination
{
    private function pagination($data, $page)
    {
        $page['total'] = $data->total();
        $page['current_page'] = $data->currentPage();
        $page['last_page'] = $data->lastPage();
        $page['per_page'] = $data->perPage();
        $page['from'] = $data->firstItem();
        $page['to'] = $data->lastItem();
        $page['has_next'] = false;
        if ($data->nextPageUrl() != null) {
            $page['has_next'] = true;
        }
        return $page;
    }

}
