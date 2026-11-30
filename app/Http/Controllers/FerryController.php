<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FerryController extends Controller
{
    private const ROUTES = [
        'bc-hf' => ['Batam Centre', 'HarbourFront', 'Batam', 'Singapura'],
        'hf-bc' => ['HarbourFront', 'Batam Centre', 'Singapura', 'Batam'],
        'bc-tm' => ['Batam Centre', 'Tanah Merah', 'Batam', 'Singapura'],
        'tm-bc' => ['Tanah Merah', 'Batam Centre', 'Singapura', 'Batam'],
    ];

    private function page(string $screen, array $data = [])
    {
        return view('ferry', array_merge(['screen' => $screen, 'routes' => self::ROUTES], $data));
    }

    private function trips(string $route): array
    {
        $outbound = str_starts_with($route, 'bc-');
        // Illustrative local departure/arrival times, including UTC+7 / UTC+8 difference.
        $times = $outbound ? [['08:00','10:10'],['11:30','13:40'],['15:00','17:10']] : [['09:00','09:10'],['12:30','12:40'],['16:00','16:10']];
        $items = [];
        foreach ($times as $i => $time) {
            $items[] = ['id' => (string)($i+1), 'operator' => ['OceanLink Demo','BlueWave Demo','OceanLink Demo'][$i], 'departure'=>$time[0], 'arrival'=>$time[1], 'price'=>[350000,325000,375000][$i], 'duration'=>'1 jam 10 menit', 'class'=>'Ekonomi'];
        }
        return $items;
    }

    private function selection(Request $request): array
    {
        $s = $request->session()->get('ferry.search');
        abort_unless(is_array($s) && isset(self::ROUTES[$s['route'] ?? '']), 404, 'Cari jadwal terlebih dahulu.');
        return $s;
    }

    private function tripFor(array $s, string $id): array
    {
        $trip = collect($this->trips($s['route']))->firstWhere('id', $id);
        abort_unless($trip, 404);
        return $trip;
    }

    public function home() { return $this->page('home'); }
    public function welcome() { return $this->page('welcome'); }
    public function loginPage() { return Auth::check() ? redirect()->route('home') : $this->page('login'); }
    public function registerPage() { return Auth::check() ? redirect()->route('home') : $this->page('register'); }

    public function register(Request $request)
    {
        $data = $request->validate(['name'=>'required|string|max:80','email'=>'required|email|max:255|unique:users,email','password'=>'required|string|min:10|max:128|confirmed']);
        $user = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>Hash::make($data['password'])]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('home')->with('notice','Akun demo berhasil dibuat.');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email'=>'required|email','password'=>'required|string']);
        if (!Auth::attempt($data)) return back()->withErrors(['email'=>'Email atau password tidak sesuai.'])->onlyInput('email');
        $request->session()->regenerate();
        return redirect()->route('home')->with('notice','Selamat datang kembali.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('notice','Kamu telah keluar. Riwayat simulasi sesi sebelumnya dihapus.');
    }

    public function search(Request $request)
    {
        $data = $request->validate(['route'=>['required',Rule::in(array_keys(self::ROUTES))],'date'=>'required|date_format:Y-m-d|after_or_equal:today','count'=>'required|integer|min:1|max:4','sort'=>'nullable|in:time,price']);
        $s = ['route'=>$data['route'],'date'=>$data['date'],'count'=>(int)$data['count']];
        $request->session()->put('ferry.search',$s);
        $request->session()->forget('ferry.draft');
        $trips = collect($this->trips($s['route']));
        if (($data['sort'] ?? 'time') === 'price') $trips = $trips->sortBy('price');
        return $this->page('search',['selection'=>$s,'trips'=>$trips->values(),'sort'=>$data['sort'] ?? 'time']);
    }

    public function detail(Request $request, string $id)
    {
        $s=$this->selection($request);
        return $this->page('detail',['selection'=>$s,'trip'=>$this->tripFor($s,$id)]);
    }

    public function passengers(Request $request, string $id)
    {
        $s=$this->selection($request);
        return $this->page('passengers',['selection'=>$s,'trip'=>$this->tripFor($s,$id)]);
    }

    public function checkout(Request $request)
    {
        $s=$this->selection($request);
        $data=$request->validate(['trip_id'=>'required|string','passengers'=>'required|array|size:'.$s['count'],'passengers.*'=>'required|string|max:80','consent'=>'accepted']);
        $trip=$this->tripFor($s,$data['trip_id']);
        $draft=['selection'=>$s,'trip'=>$trip,'passengers'=>array_values($data['passengers']),'total'=>$trip['price']*$s['count'],'token'=>Str::random(32)];
        $request->session()->put('ferry.draft',$draft);
        return redirect()->route('review');
    }

    public function review(Request $request)
    {
        $draft=$request->session()->get('ferry.draft');
        if (!$draft) return redirect()->route('home')->with('notice','Pilih jadwal sebelum melakukan checkout.');
        return $this->page('checkout',['booking'=>$draft]);
    }

    public function confirm(Request $request)
    {
        $data=$request->validate(['token'=>'required|string','payment'=>'required|in:simulation']);
        $draft=$request->session()->get('ferry.draft');
        if (!$draft || !hash_equals($draft['token'],$data['token'])) return redirect()->route('home')->with('notice','Sesi checkout sudah berakhir.');
        $code='BF-DEMO-'.Str::upper(Str::random(8));
        unset($draft['token']);
        $draft['code']=$code;
        $draft['created_at']=now()->toDateTimeString();
        $bookings=$request->session()->get('ferry.bookings',[]);
        $bookings[$code]=$draft;
        $request->session()->put('ferry.bookings',array_slice($bookings,-30,null,true));
        $request->session()->forget('ferry.draft');
        return redirect()->route('success',$code);
    }

    private function bookingFor(Request $request, string $code): array
    {
        $booking=$request->session()->get('ferry.bookings',[])[$code] ?? null;
        abort_unless($booking,404);
        return $booking;
    }

    public function success(Request $request,string $code) { return $this->page('success',['booking'=>$this->bookingFor($request,$code)]); }
    public function ticket(Request $request,string $code) { return $this->page('ticket',['booking'=>$this->bookingFor($request,$code)]); }
    public function history(Request $request) { return $this->page('history',['bookings'=>array_reverse($request->session()->get('ferry.bookings',[]),true)]); }
    public function profile() { return $this->page('profile'); }
}
