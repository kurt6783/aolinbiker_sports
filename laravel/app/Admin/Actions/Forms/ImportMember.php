<?php

namespace App\Admin\Actions\Forms;

use App\Admin\Actions\Imports\ImportMember as ImportMemberImport;
use Dcat\Admin\Widgets\Form;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ImportMember extends Form
{
    protected $uploadDir = 'uploads/';

    public function handle(array $input)
    {
        try {
            $file = $input['file'];
            $import = new ImportMemberImport();
            Excel::import($import, $file, 'public');

            return $this->response()
                ->success('資料匯入成功')
                ->alert()
                ->refresh();
        } catch (ValidationException $e) {
            $errorMessage = '';
            foreach ($e->failures() as $failue) {
                $errorMessage .= "第" . $failue->row() . "行資料錯誤: " . implode(',', $failue->errors());
            }
            throw new Exception($errorMessage);
        } catch (\Exception $e) {
            return $this->response()->error($e->getMessage());
        }
    }

    public function form()
    {
        $this->file('file', '僅接受 XLSX 檔案 (.xlsx)')
            ->rules('required', ['required' => '檔案不能為空'])
            ->accept('xlsx');
        $this->disableResetButton();
    }
}
