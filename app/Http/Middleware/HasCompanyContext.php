<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Soap\Url;
use Symfony\Component\HttpFoundation\Response;

class HasCompanyContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('company_id')) {
            return $next($request);
        }
        session()->flash('errorMsg', 'Please select a company to continue.');
        return redirect(url()->previous());
    }
}
