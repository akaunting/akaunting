<?php

namespace App\Http\Middleware;

use Closure;
use OutOfBoundsException;
use Illuminate\Support\Str;
use InvalidArgumentException;
use UnexpectedValueException;

class Money
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (! in_array($request->method(), ['POST', 'PATCH', 'PUT'])) {
            return $next($request);
        }

        $currency_code = default_currency();

        if ($request->get('currency_code')) {
            $currency_code = $request->get('currency_code');
        }

        $parameters = [
            'amount',
            'sale_price',
            'purchase_price',
            'opening_balance',
        ];

        foreach ($parameters as $parameter) {
            if (!$request->has($parameter)) {
                continue;
            }

            $money_format = $request->get($parameter);

            if (! is_scalar($money_format) || ! preg_match("/^(?=.*?[0-9])[0-9.,]+$/", $money_format)) {
                continue;
            }

            if ($parameter == 'sale_price' || $parameter == 'purchase_price') {
                $money_format = Str::replace(',', '.', $money_format);

                if (($dot_count = Str::substrCount($money_format, '.')) > 1) {
                    if ($dot_count > 2) {
                        $money_format = Str::replaceLast('.', '#', $money_format);
                        $money_format = Str::replace('.', '', $money_format);
                        $money_format = Str::replaceFirst('#', '.', $money_format);
                    } else {
                        $money_format = Str::replaceFirst('.', '', $money_format);
                    }
                }

                $money_format = (double) $money_format;
            }

            $amount = $this->getAmount($money_format, $currency_code);

            $request->request->set($parameter, $amount);
        }

        $document_number = $request->get('document_number');
        $items = $request->get('items');

        if (isset($document_number) || !empty($items)) {
            if (!empty($items)) {
                foreach ($items as $key => $item) {
                    if (!isset($item['price'])) {
                        continue;
                    }

                    if (! is_scalar($item['price']) || ! preg_match("/^(?=.*?[0-9])[0-9.,]+$/", $item['price'])) {
                        continue;
                    }

                    $amount = $item['price'];

                    try {
                        $symbol = currency($currency_code)->getSymbol();
                    } catch (InvalidArgumentException | OutOfBoundsException | UnexpectedValueException $e) {
                        $symbol = null;
                    }

                    if ($symbol !== null && strpos($item['price'], $symbol) !== false) {
                        $amount = $this->getAmount($item['price'], $currency_code);
                    }

                    $items[$key]['price'] = $amount;
                }

                $request->request->set('items', $items);
            }
        }

        return $next($request);
    }

    protected function getAmount($money_format, $currency_code)
    {
        try {
            if (currency($currency_code)->getDecimalMark() !== '.') {
                $money_format = Str::replaceFirst('.', currency($currency_code)->getDecimalMark(), $money_format);
            }

            $amount = money($money_format, $currency_code, false)->getAmount();
        } catch (InvalidArgumentException | OutOfBoundsException | UnexpectedValueException $e) {
            report($e);

            $amount = 0;

            if ($money_format === null) {
                $amount = $money_format;
            }
        }

        return $amount;
    }
}
