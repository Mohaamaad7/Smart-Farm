<?php

declare(strict_types=1);

use App\Models\Farm;
use App\Support\Tenancy\FarmContext;
use App\Support\Tenancy\MissingFarmContextException;
use Tests\Fixtures\ScopedRecord;

beforeEach(function (): void {
    $this->context = app(FarmContext::class);
    $this->farmA = Farm::factory()->create();
    $this->farmB = Farm::factory()->create();

    $this->context->runAs($this->farmA, fn () => ScopedRecord::create(['label' => 'A-1']));
    $this->context->runAs($this->farmB, fn () => ScopedRecord::create(['label' => 'B-1']));
});

it('sees only the records of the active farm', function (): void {
    $this->context->set($this->farmA);

    expect(ScopedRecord::pluck('label')->all())->toBe(['A-1']);
});

it('fails closed when no farm is in context', function (): void {
    $this->context->clear();

    expect(ScopedRecord::count())->toBe(0);
});

it('cannot fetch another farm record by id', function (): void {
    $this->context->set($this->farmB);
    $recordB = ScopedRecord::first();

    $this->context->set($this->farmA);

    expect(ScopedRecord::find($recordB->id))->toBeNull();
});

it('stamps farm_id from the context on create', function (): void {
    $this->context->set($this->farmB);

    expect(ScopedRecord::create(['label' => 'B-2'])->farm_id)->toBe($this->farmB->id);
});

it('refuses to create without a farm in context', function (): void {
    $this->context->clear();

    ScopedRecord::create(['label' => 'orphan']);
})->throws(MissingFarmContextException::class);

it('refuses to create a record for a different farm than the active one', function (): void {
    $this->context->set($this->farmA);

    ScopedRecord::create(['label' => 'cross', 'farm_id' => $this->farmB->id]);
})->throws(LogicException::class);

it('refuses to move a record to another farm', function (): void {
    $this->context->set($this->farmA);
    $record = ScopedRecord::first();

    $record->update(['farm_id' => $this->farmB->id]);
})->throws(LogicException::class);

it('allows explicit platform-level access across farms via bypass', function (): void {
    $this->context->clear();

    expect($this->context->bypass(fn () => ScopedRecord::count()))->toBe(2);
});

it('restores the previous farm after runAs', function (): void {
    $this->context->set($this->farmA);

    $this->context->runAs($this->farmB, fn () => null);

    expect($this->context->id())->toBe($this->farmA->id);
});
