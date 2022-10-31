@extends('layouts.master')

@section('content-header')
<h1>
    {{ trans('blog::post.title.post') }}
</h1>
<ol class="breadcrumb">
    <li><a href="{{ route('dashboard.index') }}"><i class="fa fa-dashboard"></i> {{ trans('core::core.breadcrumb.home') }}</a></li>
    <li class="active">{{ trans('blog::post.title.post') }}</li>
</ol>
@stop

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="row">
            <div class="btn-group pull-right" style="margin: 0 15px 15px 0;">
                <a href="{{ route('admin.blog.post.create') }}" class="btn btn-primary btn-flat" style="padding: 4px 10px;">
                    <i class="fa fa-pencil"></i> {{ trans('blog::post.button.create post') }}
                </a>
            </div>
        </div>
        <div class="box box-primary">
            <div class="box-header">
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <table class="data-table table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>{{ trans('blog::post.table.status') }}</th>
                            <th>{{ trans('blog::post.table.title') }}</th>
                            <th>{{ trans('blog::post.table.category') }}</th>
                            <th>{{ trans('blog::post.table.language') }}</th>
                            <th>{{ trans('blog::post.table.post date') }}</th>
                            <th data-sortable="false">{{ trans('blog::post.table.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                    @if (isset($posts))
                        @foreach ($posts as $post)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.blog.post.edit', [$post->id]) }}">
                                        {{ $post->id }}
                                    </a>
                                </td>
                                <td>
                                    <span class="label {{ $post->present()->statusLabelClass }}">
                                        {{ $post->present()->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.blog.post.edit', [$post->id]) }}">
                                        {{ $post->translate($post->locale)->title ?? '' }}
                                    </a>
                                </td>
                                <td>

                                    {{ $post->category ? $post->category->name : '' }}
                                    @if ($post->order > 0)
                                        ({{ $post->order }})
                                    @endif
                                </td>
                                <td>
                                    {{ $post->locale }}
                                </td>
                                <td>
                                    {{ date('Y-m-d', strToTime($post->post_date)) }}
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.blog.post.edit', [$post->id]) }}" class="btn btn-default btn-flat"><i class="fa fa-pencil"></i></a>
                                        <a href="{{ route('admin.blog.post.copy', [$post->id]) }}" class="btn btn-default btn-flat"><i class="fa fa-copy"></i></a>
                                        @if (config('asgard.blog.config.use-blocks'))
                                            <a href="{{ route('admin.bocian.blocks.edit', [$post->id, get_class($post)]) }}" class="btn btn-primary btn-flat">
                                                <i class="fa fa-file-text-o"></i>
                                                {{ UniversalBlock::all($post)->count() }}
                                            </a>
                                        @endif
                                        <button class="btn btn-danger btn-flat" data-toggle="modal" data-target="#modal-delete-confirmation" data-action-target="{{ route('admin.blog.post.destroy', [$post->id]) }}"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Id</th>
                            <th>{{ trans('blog::post.table.status') }}</th>
                            <th>{{ trans('blog::post.table.title') }}</th>
                            <th>{{ trans('blog::post.table.category') }}</th>
                            <th>{{ trans('blog::post.table.language') }}</th>
                            <th>{{ trans('blog::post.table.post date') }}</th>
                            <th>{{ trans('blog::post.table.actions') }}</th>
                        </tr>
                    </tfoot>
                </table>
            <!-- /.box-body -->
            </div>
        <!-- /.box -->
        </div>
    </div>
</div>
@include('core::partials.delete-modal')
@stop

@section('footer')
    <a data-toggle="modal" data-target="#keyboardShortcutsModal"><i class="fa fa-keyboard-o"></i></a> &nbsp;
@stop
@section('shortcuts')
    <dl class="dl-horizontal">
        <dt><code>c</code></dt>
        <dd>{{ trans('blog::post.title.create post') }}</dd>
    </dl>
@stop

@section('scripts')
<?php $locale = App::getLocale(); ?>
<script type="text/javascript">
    $( document ).ready(function() {
        $(document).keypressAction({
            actions: [
                { key: 'c', route: "<?= route('admin.blog.post.create') ?>" }
            ]
        });
    });
    $(function () {
        $('.data-table').dataTable({
            "paginate": true,
            "pageLength": 50,
            "lengthChange": true,
            "filter": true,
            "sort": true,
            "info": true,
            "autoWidth": true,
            "order": [[ 0, "desc" ]],
            "language": {
                "url": '<?php echo Module::asset("core:js/vendor/datatables/{$locale}.json") ?>'
            }
        });
    });
</script>
@stop
