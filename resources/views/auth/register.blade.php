<!DOCTYPE html>
@extends('layouts.app')
@section('title', 'register')
@section('content')

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Create Account - IT Admin Portal</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-md bg-background text-on-background antialiased">
<!-- Auth Card -->
<main class="w-full max-w-[480px] bg-surface-container-lowest rounded-[12px] shadow-level-1 border border-outline-variant/30 flex flex-col overflow-hidden">
<!-- Header -->
<header class="pt-xxl px-xl pb-lg flex flex-col items-center text-center">
<img alt="IT Management System Logo" class="w-10 h-10 mb-lg" src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFAAAABQCAYAAACOEfKtAAAGEUlEQVR4AeyZf0yUZRzAv8/LLwEPImpRm27MAHULI0DWWhtdmzpXUCZCyFZtyT/NJZdLszmvVXPmhJzrj2BOm1QgVkBtmZX9Uy4VsMjpWDqNfqFhBXQIx909fb8vHHHxvvfc3XsvP+6ed/e99+H76/k+n/d97+W7R4EgjoIKWwnKEZQulN7C8prhwgobn89SUF7jQPkJpRPXdKRwQ82jQSABIcB7Kren5VfY9uIEQwygDaUKJQ9lETCWGMxkc9GXMZaEshjlPlxTFSisvaDc9jetmdYuqlkX4PIye3x+uc22wOO8jE5bcYKFomSRYmcMUmnNtPaCipoaYqG3NvSbbsopedGSHDPwqcJgH1rTUKL1k8aA1SYpA0eJiRaEaQBXltuyLYljZwGYFeShEmCMlVqSXGcKyp7PURVTvnwArnz8uXTO+CcYMM1xSkxUDhnAUqbEtOc/+cJtUwFMAiwutsfyhPiPAVgWyEObAINs5vG0FiMrmDgmATruGNgKwO4HefglgE/nA+Osxt1UgOO3JdsxrpLfQgIMXsor23w7+akAmYe/BgwspJASCAGWEqPEvUqeStHGzSk4eAZFfoIiwJ8mdoprLN7KGMQHFSudgTGWQOwUxviaKOMRtuUSOwUYvzdsGaMtEbJTAFgGyCNEAixDAc4lwBDxETv8DWQJocZHexy9SPARjnYMxtYvARrjBxKgBGiQgMFweQdKgAYJGAyXd6AEaJCAwXDT7sCU5EQofagINq1fHQYJPQfVQLUY5KQbbgrA9FQLNO/bBi9Xb4BNT6yaVaEaqJZbU83Z1jYFoLUoFwii7mWbYQPVYi1aYcqspgA0pVKDSXFb0mAG7XBTAH7ddQFcbrf2jLOgpVqoJjOmNgXg7/1/wbotu+H1+qPQ8MGJWRWqgWqhmuYNQCq0DyG2fXUaGo59NqtCNVAtVJMZYsodaEahczWnBGjwykiAEqBBAgbD5R04VwFS/0l9qOyFQ7hC1Do1y144BHITIVbZC0+QiKCT7IUNXEzZCxvop2UvbLCXlr2wgUd3JkLlP9IGKUckwKzcfFi1/imo2rJLFRqTziArzfCIArgwNQ3WVlaDtbQSMpflQrIlRRUak45s5KNJIkRlRAF8+LGNsGhJji4KslnRR9chBINpAMPVC1M/TblEa8teUQgZizNFbnAn+pCv0DFAB1MAhrMXDnRfd8nyvACXDBCMryipD0CRc6D2cPfCdEGsgn3d9Iy7Ai0PgvEVJTUFoGjSUOxm9bKh1DI1xhSAtAdL/efUiYyMKRfl9JfjRt9v/sw+tmB8fQI1/jAFIO3BrgvTvnCgvezFrlMay9NWBeOrneE/rSkAKT3txVIfanRfmHJQLsrpT672nIfeSz3+XFTbFfQjX/WPMHyZBjAMtQWd4tTnreByuXTjnM5R+Ob4h7r2UAwRBXCg/zoc3L0NTra9B1cudoNjaFAVGpPu0J4d4BgcgHAeEQXQC+bH7k44cewdaHzzFVVoTDqvPZzniAQYTkCiXBKgiJDALgEKAInMEqCIkMAe9QAFfIRmhXM+KvSSDpoEiJ0CjPVpWqVSTADZKQBcAhSj0vHgfQpw9p2OVapFBJAd/gay4yI/adcmwBTeqsTGOU/Sj6G2i9TqEeAcnB6L40vl9LsHBgHYYZBHsAQOddbXj+FLBGBEce/C6BEU+QmMwIjbM7aTXFWA59/ffw04f5sUUsQEOMD+cy0H/iBPFSANBm/G7eTAu2ksxQ8BDt/2L0ixez0mAfa0vzE05oa1APwXr1GefQngy/YSc44+cvWwffLnbhIguX7fUverZxwivlhII8VLAB/bfg6xa8589NYNr47OPgBJ0dlS94PDDZkYEPg2FwXOnMz4TJzzL4bdPKezee/l/08+DSA5XGip+7NjacqDHPiz+EhfI12UynVcd3XHstTVxATH0z6aAFUvu93T0VR3cHA4LosD7MGr8I+qj4Iv/Cd5gNY8OBx799mm2gaw2z16y9YHOBFBL5eOptrtHc11FvDwEg7QiDC7UHpRhifc5u+J85u4pp9RzqE0opR2NNfeQmumtYsW9i8AAAD//4kO3JsAAAAGSURBVAMAIDQwiucZ1dEAAAAASUVORK5CYII="/>
<h1 class="font-headline-xl text-headline-xl text-primary mb-xs">Create Account</h1>
<p class="font-body-lg text-body-lg text-on-surface-variant">Register to get started</p>
</header>
<!-- Form Section -->
<section class="px-xl pb-xxl flex-1">
<form action="#" class="flex flex-col gap-md" method="POST">
@csrf
<!-- Full Name -->
<div class="relative">
<label class="sr-only" for="fullName">Full Name</label>
<div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[20px] text-secondary" data-icon="person">person</span>
</div>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-0 focus:shadow-input-focus transition-all duration-200 outline-none" id="name" name="name" placeholder="Full Name" required="" type="text" value="{{ old('name') }}"/>
</div>
<!-- Email -->
<div class="relative">
<label class="sr-only" for="email">Email</label>
<div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[20px] text-secondary" data-icon="mail">mail</span>
</div>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-0 focus:shadow-input-focus transition-all duration-200 outline-none" id="email" name="email" placeholder="Email" required="" type="email" value="{{ old('email') }}"/>
</div>
@error('email')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    </div>
@enderror
<!-- Position -->
<div class="relative">
<label class="sr-only" for="position">Position</label>
<div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[20px] text-secondary" data-icon="work">work</span>
</div>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-0 focus:shadow-input-focus transition-all duration-200 outline-none" id="position" name="position" placeholder="Position" type="text" value="{{ old('position') }}"/>
</div>
<!-- Password -->
<div class="relative">
<label class="sr-only" for="password">Password</label>
<div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[20px] text-secondary" data-icon="lock">lock</span>
</div>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-0 focus:shadow-input-focus transition-all duration-200 outline-none" id="password" name="password" placeholder="Password" required="" type="password" />
</div>
@error('password')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    </div>
@enderror
<!-- Confirm Password -->
<div class="relative">
<label class="sr-only" for="confirmPassword">Confirm Password</label>
<div class="absolute inset-y-0 left-0 pl-sm flex items-center pointer-events-none">
<span class="material-symbols-outlined text-[20px] text-secondary" data-icon="lock">lock</span>
</div>
<input class="w-full pl-[40px] pr-sm py-sm bg-surface-container-lowest border border-outline-variant/50 rounded-lg font-body-md text-body-md text-on-surface placeholder:text-outline focus:border-secondary focus:ring-0 focus:shadow-input-focus transition-all duration-200 outline-none" id="password" name="password_confirmation" placeholder="Confirm Password" required="" type="password"/>
</div>
@error('password')
    <div class="text-red-500 text-sm mt-1">
        {{ $message }}
    </div>
@enderror
<!-- Primary Button -->
<button class="w-full h-[48px] mt-xs bg-primary-container hover:bg-[#467294] text-on-primary font-headline-md text-headline-md rounded-[8px] transition-colors duration-200 flex items-center justify-center" type="submit">
                    Create Account
                </button>
</form>
<!-- Footer Link -->
<div class="mt-lg text-center">
<a class="font-body-md text-body-md text-[#7AAACE] hover:text-primary transition-colors duration-200" href="{{route('login')}}">
                    Already have an account? Login
                </a>
</div>
</section>
</main>
</body></html>