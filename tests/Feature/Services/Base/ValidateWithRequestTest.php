<?php

namespace Tests\Feature\Services\Base;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;
use Tests\Feature\Services\Base\ConcreteServiceTestClass as ConcreteService;

describe('BaseService - validateWithRequest', function () {

    it('returns validated data when all rules pass', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['name' => 'required|string'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        $validated = ConcreteService::callValidateWithRequest(
            ['name' => 'John'],
            $request,
        );

        expect($validated)->toBe(['name' => 'John']);
    });

    it('strips keys not covered by any rule', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['name' => 'required|string'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        $validated = ConcreteService::callValidateWithRequest(
            ['name' => 'Alice', 'extra' => 'should-be-stripped'],
            $request,
        );

        expect($validated)->toHaveKey('name')
            ->and($validated)->not->toHaveKey('extra');
    });

    it('throws a ValidationException when a required field is missing', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['email' => 'required|email'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        try {
            ConcreteService::callValidateWithRequest([], $request);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('email');
        }
    });

    it('throws a ValidationException when a field fails its rule', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['email' => 'required|email'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        try {
            ConcreteService::callValidateWithRequest(['email' => 'not-an-email'], $request);
            $this->fail('ValidationException was not thrown');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKey('email');
        }
    });

    it('uses custom messages from the request', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['age' => 'required|integer|min:18'];
            }

            public function messages(): array
            {
                return ['age.min' => 'Must be an adult.'];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        try {
            ConcreteService::callValidateWithRequest(['age' => 10], $request);
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            expect($e->errors()['age'])->toContain('Must be an adult.');
        }
    });

    it('uses custom attribute names from the request', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['dob' => 'required'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return ['dob' => 'date of birth'];
            }
        };

        try {
            ConcreteService::callValidateWithRequest([], $request);
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            expect($e->errors()['dob'][0])->toContain('date of birth');
        }
    });


    it('reports all failing fields in one exception', function () {
        $request = new class extends FormRequest {
            public function rules(): array
            {
                return ['first' => 'required', 'last' => 'required'];
            }

            public function messages(): array
            {
                return [];
            }

            public function validationAttributes(): array
            {
                return [];
            }
        };

        try {
            ConcreteService::callValidateWithRequest([], $request);
            $this->fail('Expected ValidationException');
        } catch (ValidationException $e) {
            expect($e->errors())->toHaveKeys(['first', 'last']);
        }
    });
});
