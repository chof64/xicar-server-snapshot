<?php

namespace App\Services\Resolvers;

interface ContextResolverInterface
{
    public function resolve($user): mixed;
}
