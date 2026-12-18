<?php

namespace Tests\Feature\Settings;

use App\Jobs\Banking\CreateTransaction;
use App\Jobs\Document\CreateDocument;
use App\Jobs\Document\DeleteDocument;
use App\Jobs\Setting\CreateCategory;
use App\Jobs\Setting\DeleteCategory;
use App\Models\Banking\Transaction;
use App\Models\Document\Document;
use App\Models\Setting\Category;
use App\Traits\Import;
use Illuminate\Support\Facades\DB;
use Tests\Feature\FeatureTestCase;

class CategoriesTest extends FeatureTestCase
{
    public function testItShouldSeeCategoryListPage()
    {
        $this->loginAs()
            ->get(route('categories.index'))
            ->assertStatus(200)
            ->assertSeeText(trans_choice('general.categories', 2));
    }

    public function testItShouldSeeCategoryCreatePage()
    {
        $this->loginAs()
            ->get(route('categories.create'))
            ->assertStatus(200)
            ->assertSeeText(trans('general.title.new', ['type' => trans_choice('general.categories', 1)]));
    }

    public function testItShouldCreateCategory()
    {
        $request = $this->getRequest();

        $this->loginAs()
            ->post(route('categories.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('categories', $request);
    }

    public function testItShouldNotCreateCategoryWithInvalidParent()
    {
        $request = $this->getRequest();
        $request['parent_id'] = 99999;

        $this->withExceptionHandling()
            ->loginAs()
            ->postJson(route('categories.store'), $request)
            ->assertStatus(422)
            ->assertJsonValidationErrors(['parent_id']);
    }

    public function testItShouldNotCreateCategoryWithACodeAlreadyTaken()
    {
        $this->showCategoryCode();

        $parent = Category::factory()->enabled()->income()->create(['code' => '97000']);

        Category::factory()->enabled()->income()->create(['code' => '97001', 'parent_id' => $parent->id]);

        foreach (['97000', '97001'] as $code) {
            $this->withExceptionHandling()
                ->loginAs()
                ->postJson(route('categories.store'), array_merge($this->getRequest(), ['type' => Category::INCOME_TYPE, 'code' => $code]))
                ->assertStatus(422)
                ->assertJsonValidationErrors(['code']);
        }
    }

    public function testItShouldUpdateCategoryKeepingItsCodeButNotTakingAnotherOne()
    {
        $this->showCategoryCode();

        Category::factory()->enabled()->income()->create(['code' => '97000']);

        $category = Category::factory()->enabled()->income()->create(['code' => '97001']);

        $request = array_merge($this->getRequest(), ['type' => Category::INCOME_TYPE, 'code' => '97001']);

        $this->loginAs()
            ->patch(route('categories.update', $category->id), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->withExceptionHandling()
            ->loginAs()
            ->patchJson(route('categories.update', $category->id), array_merge($request, ['code' => '97000']))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['code']);
    }

    public function testItShouldCreateCategoryWithTheCodeOfADeletedOne()
    {
        $this->showCategoryCode();

        Category::factory()->enabled()->income()->create(['code' => '97000'])->delete();

        $request = array_merge($this->getRequest(), ['type' => Category::INCOME_TYPE, 'code' => '97000']);

        $this->loginAs()
            ->post(route('categories.store'), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('success');
    }

    /**
     * A row naming a category that is not there yet, with the code of one that is, was linked to the one having the
     * code, and must not fail on the unique rule of the request.
     */
    public function testItShouldFindTheCategoryOfAnImportedRowByItsCode()
    {
        $this->showCategoryCode();

        $category = Category::factory()->enabled()->income()->create(['code' => '97000']);

        $id = $this->getImporter()->getCategoryIdFromName(['category_name' => 'Unknown', 'category_code' => '97000'], Category::INCOME_TYPE);

        $this->assertEquals($category->id, $id);
    }

    public function testItShouldCreateTheCategoryOfAnImportedRowPastTheCodeOfASubCategory()
    {
        $this->showCategoryCode();

        $parent = Category::factory()->enabled()->income()->create(['code' => '90000']);

        Category::factory()->enabled()->income()->create(['code' => '90001', 'parent_id' => $parent->id]);

        $id = $this->getImporter()->getCategoryIdFromName(['category_name' => 'Imported'], Category::INCOME_TYPE);

        $this->assertEquals('90002', Category::find($id)->code);
    }

    public function testItShouldSeeCategoryUpdatePage()
    {
        $request = $this->getRequest();

        $category = $this->dispatch(new CreateCategory($request));

        $this->loginAs()
            ->get(route('categories.edit', $category->id))
            ->assertStatus(200)
            ->assertSee($category->name);
    }

    public function testItShouldUpdateCategory()
    {
        $request = $this->getRequest();

        $category = $this->dispatch(new CreateCategory($request));

        $request['name'] = $this->faker->text(15);

        $this->loginAs()
            ->patch(route('categories.update', $category->id), $request)
            ->assertStatus(200)
            ->assertSee($request['name']);

        $this->assertFlashLevel('success');

        $this->assertDatabaseHas('categories', $request);
    }

    public function testItShouldNotEnableDisabledCategoryWithBulkUpdate()
    {
        $category = $this->dispatch(new CreateCategory(array_merge($this->getRequest(), ['type' => 'income', 'enabled' => 0])));

        $this->loginAs()
            ->post(route('bulk-actions.action', ['group' => 'settings', 'type' => 'categories']), [
                'handle' => 'update',
                'selected' => [$category->id],
                'type' => 'expense',
            ])
            ->assertStatus(200);

        $fresh = $category->fresh();

        $this->assertEquals('expense', $fresh->type);
        $this->assertFalse($fresh->enabled);
    }

    public function testItShouldDeleteCategory()
    {
        $request = $this->getRequest();

        $this->dispatch(new CreateCategory(array_merge($request, [
            'name' => $this->faker->text(15),
        ])));

        $category = $this->dispatch(new CreateCategory($request));

        $this->loginAs()
            ->delete(route('categories.destroy', $category->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted('categories', $request);
    }

    public function testItShouldNotDeleteCategoryUsedByRecurringInvoice()
    {
        $category = $this->createCategoryUsedByRecurringDocument(Document::INVOICE_TYPE);

        $this->loginAs()
            ->delete(route('categories.destroy', $category->id))
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertNotSoftDeleted($category);
    }

    public function testItShouldNotDisableCategoryUsedByRecurringBill()
    {
        $category = $this->createCategoryUsedByRecurringDocument(Document::BILL_TYPE);

        $response = $this->loginAs()
            ->get(route('categories.disable', $category->id))
            ->assertStatus(200)
            ->assertJson(['success' => false]);

        $this->assertStringContainsString('recurring bill', $response->json('message'));

        $this->assertTrue($category->fresh()->enabled);
    }

    public function testItShouldNotChangeTypeOfCategoryUsedByRecurringExpense()
    {
        $category = $this->createCategoryUsedByRecurringExpense();

        $request = [
            'name' => $category->name,
            'type' => Category::INCOME_TYPE,
            'color' => $category->color,
            'enabled' => 1,
        ];

        $this->loginAs()
            ->patch(route('categories.update', $category->id), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertEquals(Category::EXPENSE_TYPE, $category->fresh()->type);
    }

    public function testItShouldDeleteCategoryOfDeletedRecurringInvoice()
    {
        $category = $this->createCategoryUsedByRecurringDocument(Document::INVOICE_TYPE);

        $this->dispatch(new DeleteDocument($category->invoice_recurring()->first()));

        $this->loginAs()
            ->delete(route('categories.destroy', $category->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted($category);
    }

    public function testItShouldNotDeleteCategoryUsedOnInvoiceLine()
    {
        $category = $this->createCategoryUsedOnDocumentLine(Document::INVOICE_TYPE);

        $this->loginAs()
            ->delete(route('categories.destroy', $category->id))
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertNotSoftDeleted($category);
    }

    public function testItShouldNotChangeTypeOfCategoryUsedOnBillLine()
    {
        $category = $this->createCategoryUsedOnDocumentLine(Document::BILL_TYPE);

        $request = [
            'name' => $category->name,
            'type' => Category::INCOME_TYPE,
            'color' => $category->color,
            'enabled' => 1,
        ];

        $this->loginAs()
            ->patch(route('categories.update', $category->id), $request)
            ->assertStatus(200);

        $this->assertFlashLevel('danger');

        $this->assertEquals(Category::EXPENSE_TYPE, $category->fresh()->type);
    }

    public function testItShouldNotDisableCategoryUsedOnRecurringInvoiceLine()
    {
        $category = $this->createCategoryUsedOnDocumentLine(Document::INVOICE_TYPE, true);

        $response = $this->loginAs()
            ->get(route('categories.disable', $category->id))
            ->assertStatus(200)
            ->assertJson(['success' => false]);

        $this->assertStringContainsString('recurring invoice', $response->json('message'));

        $this->assertTrue($category->fresh()->enabled);
    }

    public function testItShouldCountTheDocumentOnceForALineInItsCategory()
    {
        // The line is in the category of the invoice, so the invoice is counted and not its line as well
        $category = $this->createCategoryUsedByDocument(Document::INVOICE_TYPE);

        $this->assertEquals([strtolower(trans_choice('general.invoices', 1))], (new DeleteCategory($category))->getRelationships());
    }

    public function testItShouldDeleteCategoryOfDeletedInvoiceLine()
    {
        $category = $this->createCategoryUsedOnDocumentLine(Document::INVOICE_TYPE);

        $this->dispatch(new DeleteDocument($category->invoice_items()->first()->document));

        $this->loginAs()
            ->delete(route('categories.destroy', $category->id))
            ->assertStatus(200);

        $this->assertFlashLevel('success');

        $this->assertSoftDeleted($category);
    }

    /**
     * A category on a line of a document that is in another category, as a line can have a category of its own.
     */
    public function createCategoryUsedOnDocumentLine(string $type, bool $recurring = false): Category
    {
        $category_type = ($type == Document::INVOICE_TYPE) ? 'income' : 'expense';

        $document_category = $this->dispatch(new CreateCategory(Category::factory()->$category_type()->enabled()->raw()));
        $category = $this->dispatch(new CreateCategory(Category::factory()->$category_type()->enabled()->raw()));

        $factory = Document::factory()->$type()->items();

        $request = ($recurring ? $factory->recurring() : $factory)->raw();
        $request['category_id'] = $document_category->id;
        $request['items'][0]['category_id'] = $category->id;

        $this->dispatch(new CreateDocument($request));

        return $category;
    }

    public function createCategoryUsedByDocument(string $type): Category
    {
        $category_type = ($type == Document::INVOICE_TYPE) ? 'income' : 'expense';

        $category = $this->dispatch(new CreateCategory(Category::factory()->$category_type()->enabled()->raw()));

        $request = Document::factory()->$type()->items()->raw();
        $request['category_id'] = $category->id;
        $request['items'][0]['category_id'] = $category->id;

        $this->dispatch(new CreateDocument($request));

        return $category;
    }

    public function createCategoryUsedByRecurringDocument(string $type): Category
    {
        $category_type = ($type == Document::INVOICE_TYPE) ? 'income' : 'expense';

        $category = $this->dispatch(new CreateCategory(Category::factory()->$category_type()->enabled()->raw()));

        $request = Document::factory()->$type()->items()->recurring()->raw();
        $request['category_id'] = $category->id;
        $request['items'][0]['category_id'] = $category->id;

        $this->dispatch(new CreateDocument($request));

        return $category;
    }

    public function createCategoryUsedByRecurringExpense(): Category
    {
        $category = $this->dispatch(new CreateCategory(Category::factory()->expense()->enabled()->raw()));

        $request = Transaction::factory()->expense()->recurring()->raw();
        $request['category_id'] = $category->id;

        $this->dispatch(new CreateTransaction($request));

        return $category;
    }

    public function testItShouldGetNextCategoryCodeInOneQuery()
    {
        $parents = Category::factory()->count(3)->enabled()->sequence(
            ['code' => '90000'],
            ['code' => '90005'],
            ['code' => 'ABC'],
        )->create();

        Category::factory()->enabled()->create([
            'code' => '99999',
            'parent_id' => $parents->first()->id,
        ]);

        DB::enableQueryLog();

        $code = (new Category)->getNextCategoryCode();

        $queries = DB::getQueryLog();
        DB::disableQueryLog();

        $this->assertEquals(90006, $code);
        $this->assertCount(1, $queries);
    }

    /**
     * The code is hidden for the core types, and shown and required when an app like Double-Entry says so.
     */
    protected function showCategoryCode(): void
    {
        config(['type.category.' . Category::INCOME_TYPE . '.hide' => []]);
    }

    protected function getImporter(): object
    {
        return new class {
            use Import;
        };
    }

    public function getRequest()
    {
        return Category::factory()->enabled()->raw();
    }
}
