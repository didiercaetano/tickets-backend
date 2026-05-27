<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Validation\ValidationException;

trait Relationship
{
    function hasNoRelations(array $relationships, bool $errorHandling = false)
    {
        foreach ($relationships as $relationship) {
            $model = $this;
            $segments = explode('.', $relationship);
            $lastSegment = array_pop($segments);

            foreach ($segments as $segment) {
                if (!method_exists($model, $segment)) {
                    throw ValidationException::withMessages([
                        'relation_not_exists' => trans('validation.relation_not_exists', [
                            'relation' => $segment,
                            'model' => get_class($model),
                        ]),
                    ]);
                }

                $instance = $model->$segment;

                if (!$instance) continue 2;


                $model = $instance;
            }

            if (!method_exists($model, $lastSegment)) {
                throw ValidationException::withMessages([
                    'relation_not_exists' => trans('validation.relation_not_exists', [
                        'relation' => $lastSegment,
                        'model' => get_class($model),
                    ]),
                ]);
            }

            $finalRelation = $model->$lastSegment();

            if (!($finalRelation instanceof Relation)) {
                throw ValidationException::withMessages([
                    'relation_not_exists' => trans('validation.relation_not_exists', [
                        'relation' => $lastSegment,
                        'model' => get_class($model),
                    ]),
                ]);
            }

            if ($finalRelation->exists()) {
                if ($errorHandling) {
                    throw ValidationException::withMessages([
                        'integrity_violation' => trans('validation.integrity_violation'),
                    ]);
                }
                return false;
            }
        }

        return true;
    }
}
