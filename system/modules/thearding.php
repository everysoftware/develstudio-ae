<?

class Async
{
    public static function execute()
    {
        global $APPLICATION;
        
        $args = func_get_args();
        $t = new TThread('Async::run');
        $t->func    = array_shift($args);
        $t->params  = $args;
        $t->done    = false;
        usleep(1000); // на всякий случай
        $APPLICATION->processMessages();
        usleep(1000); // на всякий случай
        $t->resume();
        usleep(1000); // на всякий случай
        $APPLICATION->processMessages();
        while (!$t->done) {
            $APPLICATION->processMessages();
            usleep(1000); // а тут чтоб не жрало много ресурсов
        }
        return $t->result;
    }

    public static function run($t)
    {
        $t = TThread::get($t);
        $t->result = call_user_func_array($t->func, $t->params);
        usleep(10000);
        $t->done = true;
    }
}

function file_get_contents_ex($url)
{
	return ASync::execute('file_get_contents', $url);
}