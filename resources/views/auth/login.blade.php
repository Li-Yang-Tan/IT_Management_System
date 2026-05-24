<!DOCTYPE html>
@extends('layouts.app')
@section('title', 'Login')
@section('content')

<html class="light" lang="en">
<head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>IT Admin Portal - Login</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
</head>
<body class="bg-background text-on-surface min-h-screen flex items-center justify-center font-body-md p-md">
<main class="w-full max-w-[480px]">
@if (session('success'))
    <div class="bg-green-100 border border-green-300 text-green-700 p-3 rounded mb-4 relative">
        {{ session('success') }}

        <button onclick="this.parentElement.remove()" 
            class="absolute right-2 top-1 text-green-700">
            ×
        </button>
    </div>
@endif
<div class="bg-surface-container-lowest rounded-xl shadow-level-1 border border-surface-variant p-xxl md:p-xl flex flex-col gap-lg">
<div class="text-center flex flex-col items-center gap-sm">
<img alt="IT Management System Logo" class="w-[40px] h-[40px] rounded-lg" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAABQCAYAAACOEfKtAAAGEUlEQVR4AeyZf0yUZRzAv8/LLwEPImpRm27MAHULI0DWWhtdmzpXUCZCyFZtyT/NJZdLszmvVXPmhJzrj2BOm1QgVkBtmZX9Uy4VsMjpWDqNfqFhBXQIx909fb8vHHHxvvfc3XsvP+6ed/e99+H76/k+n/d97+W7R4EgjoIKWwnKEZQulN7C8prhwgobn89SUF7jQPkJpRPXdKRwQ82jQSABIcB7Kren5VfY9uIEQwygDaUKJQ9lETCWGMxkc9GXMZaEshjlPlxTFSisvaDc9jetmdYuqlkX4PIye3x+uc22wOO8jE5bcYKFomSRYmcMUmnNtPaCipoaYqG3NvSbbsopedGSHDPwqcJgH1rTUKL1k8aA1SYpA0eJiRaEaQBXltuyLYljZwGYFeShEmCMlVqSXGcKyp7PURVTvnwArnz8uXTO+CcYMM1xSkxUDhnAUqbEtOc/+cJtUwFMAiwutsfyhPiPAVgWyEObAINs5vG0FiMrmDgmATruGNgKwO4HefglgE/nA+Osxt1UgOO3JdsxrpLfQgIMXsor23w7+akAmYe/BgwspJASCAGWEqPEvUqeStHGzSk4eAZFfoIiwJ8mdoprLN7KGMQHFSudgTGWQOwUxviaKOMRtuUSOwUYvzdsGaMtEbJTAFgGyCNEAixDAc4lwBDxETv8DWQJocZHexy9SPARjnYMxtYvARrjBxKgBGiQgMFweQdKgAYJGAyXd6AEaJCAwXDT7sCU5EQofagINq1fHQYJPQfVQLUY5KQbbgrA9FQLNO/bBi9Xb4BNT6yaVaEaqJZbU83Z1jYFoLUoFwii7mWbYQPVYi1aYcqspgA0pVKDSXFb0mAG7XBTAH7ddQFcbrf2jLOgpVqoJjOmNgXg7/1/wbotu+H1+qPQ8MGJWRWqgWqhmuYNQCq0DyG2fXUaGo59NqtCNVAtVJMZYsodaEahczWnBGjwykiAEqBBAgbD5R04VwFS/0l9qOyFQ7hC1Do1y144BHITIVbZC0+QiKCT7IUNXEzZCxvop2UvbLCXlr2wgUd3JkLlP9IGKUckwKzcfFi1/imo2rJLFRqTziArzfCIArgwNQ3WVlaDtbQSMpflQrIlRRUak45s5KNJIkRlRAF8+LGNsGhJji4KslnRR9chBINpAMPVC1M/TblEa8teUQgZizNFbnAn+pCv0DFAB1MAhrMXDnRfd8nyvACXDBCMryipD0CRc6D2cPfCdEGsgn3d9Iy7Ai0PgvEVJTUFoGjSUOxm9bKh1DI1xhSAtAdL/efUiYyMKRfl9JfjRt9v/sw+tmB8fQI1/jAFIO3BrgvTvnCgvezFrlMay9NWBeOrneE/rSkAKT3txVIfanRfmHJQLsrpT672nIfeSz3+XFTbFfQjX/WPMHyZBjAMtQWd4tTnreByuXTjnM5R+Ob4h7r2UAwRBXCg/zoc3L0NTra9B1cudoNjaFAVGpPu0J4d4BgcgHAeEQXQC+bH7k44cewdaHzzFVVoTDqvPZzniAQYTkCiXBKgiJDALgEKAInMEqCIkMAe9QAFfIRmhXM+KvSSDpoEiJ0CjPVpWqVSTADZKQBcAhSj0vHgfQpw9p2OVapFBJAd/gay4yI/adcmwBTeqsTGOU/Sj6G2i9TqEeAcnB6L40vl9LsHBgHYYZBHsAQOddbXj+FLBGBEce/C6BEU+QmMwIjbM7aTXFWA59/ffw04f5sUUsQEOMD+cy0H/iBPFSANBm/G7eTAu2ksxQ8BDt/2L0ixez0mAfa0vzE05oa1APwXr1GefQngy/YSc44+cvWwffLnbhIguX7fUverZxwivlhII8VLAB/bfg6xa8589NYNr47OPgBJ0dlS94PDDZkYEPg2FwXOnMz4TJzzL4bdPKezee/l/08+DSA5XGip+7NjacqDHPiz+EhfI12UynVcd3XHstTVxATH0z6aAFUvu93T0VR3cHA4LosD7MGr8I+qj4Iv/Cd5gNY8OBx799mm2gaw2z16y9YHOBFBL5eOptrtHc11FvDwEg7QiDC7UHpRhifc5u+J85u4pp9RzqE0opR2NNfeQmumtYsW9i8AAAD//4kO3JsAAAAGSURBVAMAIDQwiucZ1dEAAAAASUVORK5CYII="/>
<div>
<h1 class="font-headline-xl text-headline-xl text-on-surface mb-xs">Welcome Back</h1>
<p class="font-body-md text-body-md text-on-surface-variant">Login to access your IT management dashboard</p>
</div>
</div>
<form class="flex flex-col gap-md" method="POST">
@csrf
<div class="flex flex-col gap-xs relative">
<label class="font-label-md text-label-md text-on-surface sr-only" for="email">Email</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-sm text-primary-container text-[20px] pointer-events-none">mail</span>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring focus:ring-secondary-fixed-dim/30 focus:outline-none transition-all duration-200" id="email" name="email" placeholder="Email Address" required="" type="email" value="{{old('email')}}"/>
</div>
</div>
@error('email')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    </div>
@enderror
<div class="flex flex-col gap-xs relative">
<label class="font-label-md text-label-md text-on-surface sr-only" for="password">Password</label>
<div class="relative flex items-center">
<span class="material-symbols-outlined absolute left-sm text-primary-container text-[20px] pointer-events-none">lock</span>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant rounded-lg font-body-md text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-secondary focus:ring focus:ring-secondary-fixed-dim/30 focus:outline-none transition-all duration-200" id="password" name="password" placeholder="Password" required="" type="password"/>
</div>
</div>
@error('password')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    </div>
@enderror
<div class="flex items-center justify-between mt-xs">
<div class="flex items-center gap-xs">
<input class="w-sm h-sm rounded-DEFAULT border-outline-variant text-primary-container focus:ring-secondary-fixed-dim/30 transition-all duration-200 cursor-pointer" id="remember" name="remember" type="checkbox"/>
<label class="font-body-md text-body-md text-on-surface-variant cursor-pointer" for="remember">Remember me</label>
</div>
<a class="font-label-md text-label-md text-secondary hover:text-primary transition-colors duration-200" href="#">Forgot password?</a>
</div>
<button class="mt-xs w-full h-[48px] bg-primary-container text-on-primary rounded-lg font-headline-md text-headline-md hover:bg-secondary transition-colors duration-200 active:opacity-80 flex items-center justify-center gap-xs" type="submit">
                    Login
                </button>
</form>
<div class="text-center mt-xs">
<p class="font-body-md text-body-md text-on-surface-variant">
                    Don't have an account? <a class="text-secondary hover:text-primary transition-colors duration-200 font-label-md text-label-md" href="{{route('register')}}">Sign up</a>
</p>
</div>
</div>
</main>
</body></html>