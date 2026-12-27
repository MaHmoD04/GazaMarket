@include('errors.layout', ['title' => 'غير مسموح', 'text' => $exception->getMessage() ?: 'ليست لديك صلاحية لهذه الصفحة.'])
