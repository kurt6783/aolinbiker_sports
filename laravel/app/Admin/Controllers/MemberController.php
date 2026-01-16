<?php

namespace App\Admin\Controllers;

use App\Admin\Actions\Exports\MemberExport;
use App\Admin\Actions\Modals\ImportMember;
use App\Admin\Repositories\Member as MemberRepo;
use App\Http\Controllers\Controller;
use Dcat\Admin\Form;
use Dcat\Admin\Grid;
use Dcat\Admin\Layout\Content;
use Dcat\Admin\Traits\HasFormResponse;
use Maatwebsite\Excel\Excel;

class MemberController extends Controller
{
    use HasFormResponse;

    /**
     * Set Title
     */
    protected $title = '參賽者';

    /**
     * Get Title
     *
     * @return array
     */
    protected function title()
    {
        return $this->title;
    }

    /**
     * Get description for following 4 action pages.
     *
     * @return array
     */
    protected function description()
    {
        return $this->description;
    }

    /**
     * Set description for following 4 action pages.
     *
     * @var array
     */
    protected $description = [
        'index' => '列表',
        'create' => '新增',
        'edit' => '編輯',
    ];

    /**
     * Idex interface.
     *
     * @param mixed   $id
     * @param Content $content
     *
     * @return Content
     */
    public function index(Content $content)
    {
        return $content->title($this->title())
            ->description($this->description()['index'] ?? trans('admin.index'))
            ->body($this->grid());
    }

    /**
     * Create interface.
     *
     * @param Content $content
     *
     * @return Content
     */
    public function create(Content $content)
    {
        return $content->title($this->title)
            ->description($this->description()['create'] ?? trans('admin.create'))
            ->body($this->form());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return mixed
     */
    public function store()
    {
        return $this->form()->store();
    }

    /**
     * Edit interface.
     *
     * @param mixed   $id
     * @param Content $content
     *
     * @return Content
     */
    public function edit($id, Content $content)
    {
        return $content->title($this->title())
            ->description($this->description()['edit'])
            ->body($this->form()->edit($id));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param int $id
     *
     * @return \Illuminate\Http\Response
     */
    public function update($id)
    {
        return $this->form()->update($id);
    }

    /**
     * Make a grid builder.
     *
     * @return Grid
     */
    protected function grid(): Grid
    {
        return new Grid(new MemberRepo(), function (Grid $grid) {
            $grid->model()->orderBy('team_color', 'ASC')->orderBy('id', 'ASC');

            $grid->paginate(2000);

            $grid->quickSearch('name', 'phone_number', 'line_id', 'emergency_contact', 'inviter');

            $grid->filter(function ($filter) {
                $filter->expand();
                $filter->panel();

                $filter->in('team_color', '隊伍')->multipleSelect([
                    '🔴 紅勝' => '🔴 紅勝',
                    '🟢 影響綠' => '🟢 影響綠',
                    '🔵 藍不住' => '🔵 藍不住',
                    '🟡 大黃蜂' => '🟡 大黃蜂',
                ])->width(3);
            });


            $grid->column('id', '#');
            $grid->column('name', '名稱');
            $grid->column('gender', '性別');
            $grid->column('birthday', '生日')->display(function ($birthday) {
                return date('Y/m/d', ($birthday - 25569) * 86400);
            });
            $grid->column('phone_number', '電話號碼');
            $grid->column('line_id', 'Line ID');
            $grid->column('emergency_contact',  '緊急聯絡人');
            $grid->column('team_color', '隊伍顏色');
            $grid->column('team_number', '隊伍編號')->editable();
            $grid->column('inviter', '邀請人');
            $grid->column('apply_at', '報名時間')->display(function ($apply_at) {
                return date('Y/m/d H:i:s', ($apply_at - 25569) * 86400);
            });
            $grid->column('attendance_date', '參賽日期');
            $grid->column('memo', '備註');

            $grid->export()->disableExportCurrentPage();;
            $grid->tools(function (Grid\Tools $tools) {
                $tools->append(new ImportMember());
            });

            $grid->scrollbarX();
            $grid->disableActions();
            $grid->disableRowSelector();
            $grid->disableBatchActions();
            $grid->disableViewButton();
            $grid->disableDeleteButton();
            $grid->disableFilterButton();
            $grid->disableRefreshButton();
        });
    }

    /**
     * Edit Form
     *
     * @return Form
     */
    protected function form()
    {
        return Form::make(new MemberRepo, function (Form $form) {
            $form->text('name', '名稱');
            $form->select('gender', '性別')->options([
                '男' => '男',
                '女' => '女'
            ]);
            $form->date('birthday', '生日');
            $form->text('phone_number', '電話號碼');
            $form->text('line_id', 'Line ID');
            $form->text('emergency_contact',  '緊急聯絡人')->help('誰/關係/電話');
            $form->select('team_color', '隊伍顏色')->options([
                '🔴 紅勝' => '🔴 紅勝',
                '🟢 影響綠' => '🟢 影響綠',
                '🔵 藍不住' => '🔵 藍不住',
                '🟡 大黃蜂' => '🟡 大黃蜂',
            ]);
            $form->select('team_number', '隊伍編號')->options([
                0 => '未分配',
                1 => '隊伍1',
                2 => '隊伍2',
                3 => '隊伍3',
                4 => '隊伍4'
            ]);
            $form->text('inviter', '邀請人');
            $form->datetime('apply_at', '報名時間');
            $form->text('attendance_date', '參賽日期');
            $form->text('memo', '備註');

            $form->disableViewCheck();
            $form->disableEditingCheck();
            $form->disableCreatingCheck();
            $form->disableViewButton();
            $form->disableResetButton();
            $form->disableDeleteButton();
        });
    }

    /**
     * 匯出
     */
    public function export()
    {
        $data = request()->all();
        $fileName = 'member' . today() . '.xlsx';
        $export = new MemberExport($data['teamColor']);

        return $export->download(
            $fileName,
            Excel::XLSX,
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
