<?php

namespace App\Http\Controllers;

use App\Http\Resources\MenuResource;
use Exception;
use App\Models\Menu;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use App\Traits\HasPagination;
use App\traits\HasApiResponse;
use App\Http\Resources\RestaurantResource;

class RestaurantController extends Controller
{
    use HasApiResponse, HasPagination;

    // for get all restaurants
    public function index()
    {
        try {
            $data = Restaurant::paginate(10);
            $page['restaurants'] = RestaurantResource::collection($data);
            return $this->success($this->pagination($data, $page));
        } catch (Exception $e) {
            return $this->failed($e->getMessage(), 500);
        }
    }

    
    public function show(Restaurant $restaurant)
    {
        try {
            return $this->success(RestaurantResource::make($restaurant));
        } catch (Exception $e) {
            return $this->failed($e->getMessage(), 500);
        }
    }

    public function menu(Restaurant $restaurant) {
        try {
            $data = Menu::where('restaurant_id', $restaurant->id)->paginate(10);
            $page['menu'] = MenuResource::collection($data);
            return $this->success($this->pagination($data, $page)); 
        } catch (Exception $e) {
            return $this->failed($e->getMessage(), 500);
        }
    }
}
