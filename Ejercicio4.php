<?php

interface Strategy {
    public function execute(string $mensaje);
}

class ConcreteStrategyConsola implements Strategy {
    public function execute(string $mensaje) {
        echo "Mensaje enviado por CONSOLA: " . $mensaje;
    }
}

class ConcreteStrategyJSON implements Strategy {
    public function execute(string $mensaje) {
        echo "Mensaje enviado por JSON: " . $mensaje;
    }
}

class ConcreteStrategyArchivoTXT implements Strategy {
    public function execute(string $mensaje) {
        echo "Mensaje enviado por ARCHIVO TXT: " . $mensaje;
    }
}

class Context {
    private $strategy;

    public function setStrategy(Strategy $strategy) {
        $this->strategy = $strategy;
    }

    public function executeStrategy(string $mensaje) {
        $this->strategy->execute($mensaje);
    }
}

class ExampleApplication {
    public function main() {
        $context = new Context();
        
        echo "Ingrese el mensaje: ";
        $mensaje = trim(fgets(STDIN));
        
        echo "Seleccione el tipo de salida:";
        echo "1. Consola" ;
        echo "2. JSON" ;
        echo "3. Archivo TXT" ;
        echo "Opción: ";
        $action = trim(fgets(STDIN));
        
        if ($action == "1") {
            $context->setStrategy(new ConcreteStrategyConsola());
        }
        
        if ($action == "2") {
            $context->setStrategy(new ConcreteStrategyJSON());
        }
        
        if ($action == "3") {
            $context->setStrategy(new ConcreteStrategyArchivoTXT());
        }
        
        echo PHP_EOL;
        $context->executeStrategy($mensaje);
    }
}

$app = new ExampleApplication();
$app->main();

?>