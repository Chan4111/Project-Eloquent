<?php

namespace App\Http\Controllers;

use App\Models\user;
use Illuminate\Http\Request;

class userController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $users= User::all();

        // $users = user::find([2,3],['name','email']);

        // $users =user::count();

        // $users =user::min('age');

        // $users =user::max('age');

        // $users =user::sum('age');

        // $users =user::where('city','delhi')
        //               ->where('age','>',20 )->get();

        // $users =user::where([
        //     ['city','delhi'],
        //     ['age','>',20]
        // ])->get();
        

        // $users =user::where('city','delhi')
        //               ->orwhere('age','>',20 )
        //               ->get();
        
        
        // $users =user::whereCity('delhi')
        //                 ->whereAge(24)
        //                 ->select('name','email as User Email')
        //                 // ->get(); agar mujhe sql command dekhna hai to get() ke jagr pr toSql() lga skte hai like aise
        //                 // ->toSql(); agar hum command ke sath value bhi dekh skte hai like  
        //                 // ->toRawSql();   like select `name`, `email` as `User Email` from `users` where `city` = 'delhi' and `age` = 24
        //                 //->dd();   ye command ke sath builder bhi use krta hai
        //                 ->ddRawSql();


        // $users =user::where('Age','<>',20)
        //                  ->get();
        
        //  $users =user::whereNot('Age',20)
        //                  ->get();

        //   $users =user::whereBetween('Age',[20,25])
        //                  ->get();

        // $users =user::whereNotBetween('Age',[20,25])
        //                  ->get();

        // $users =user::whereIn('city',['delhi','mumbai'])
        //                  ->get();

         $users =user::whereNotIn('city',['delhi','mumbai'])
                         ->get();
        
        return $users;


        //  return view("welcome",compact('users')) ;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
