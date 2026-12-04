<?php

  namespace App\Http\Middleware;

  use Closure;
  use Illuminate\Http\Request;

  class ForceRoot
  {
      public function handle(Request $request, Closure $next)
      {
          if ($request->path() === 'changedomain') {
              return redirect('/');
          }
          return $next($request);
      }
  }