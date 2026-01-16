<?php

namespace App\Admin\Actions\Modals;

use App\Admin\Actions\Forms\ImportMember as ImportMemberForm;
use Dcat\Admin\Grid\Tools\AbstractTool;
use Dcat\Admin\Widgets\Modal;

class ImportMember extends AbstractTool
{
    public function render()
    {
        return Modal::make()
            ->lg()
            ->body(ImportMemberForm::make())
            ->button('<button class="btn btn-primary btn-outline">批次匯入</button>');
    }
}
