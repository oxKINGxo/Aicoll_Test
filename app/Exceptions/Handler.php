public function render($request, Throwable $e)
{
    if ($request->wantsJson()) {
        $status = 500;
        $message = 'Error interno';

        if ($e instanceof ModelNotFoundException) {
            $status = 404;
            $message = 'Recurso no encontrado';
        } elseif ($e instanceof ValidationException) {
            return response()->json(['errors' => $e->errors()], 422);
        }

        return response()->json(['error' => $message], $status);
    }

    return parent::render($request, $e);
}
