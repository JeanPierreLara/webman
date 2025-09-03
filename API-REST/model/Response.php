<?php

Class Response
{

    
	//Implementamos nuestro constructor
	public function __construct()
	{

	}

    public function createResponse($data,$message,$result,$isSuccessful,$code,$error){

        $json = array(
        "data"=>$data,
        "message"=>$message,
        "result"=>$result,
        "isSuccessful"=>$isSuccessful,
        "code"=> $code,
        "error"=>$error);
        
        return $json;
    }

    public function createSimpleResponse($message,$result,$isSuccessful,$code,$error){

        $json = array(
        "message"=>$message,
        "result"=>$result,
        "isSuccessful"=>$isSuccessful,
        "code"=> $code,
        "error"=>$error);
        
        return $json;
    }

    public function createResponseSimpleQuery($result){

        $responseEncoded = "";

        if($result["errno"] == 0){
			$responseEncoded = $this->createResponse($result["query"]->fetch_assoc(),"Se obtuvieron ".$result["affected_rows"]." registro(s)", $result["affected_rows"] == 0 ? 0 : 1, $result["affected_rows"] == 0 ? false : true, 201, null);
		}else{
			$responseEncoded = $this->createResponse(null, $result["error"], 0, false, 500, $result["error_list"]);
		}
        
        return $responseEncoded;
    }

    public function createResponseDelete($result){

        $responseEncoded = "";

        if($result["errno"] == 0){
			if($result["affected_rows"] == 0){
				$responseEncoded = $this->createSimpleResponse("No se elimino registro alguno", 0, false, 201, $result["error_list"]);
			}else{
				$responseEncoded = $this->createSimpleResponse("Se elimino ".$result["affected_rows"]." registro(s)", $result["affected_rows"] == 0 ? 0 : 1, $result["affected_rows"] == 0 ? false : true, 201, null);
			}
		}else{
			$responseEncoded = $this->createSimpleResponse($result["error"], 0, false, 500, $result["error_list"]);
		}
        
        return $responseEncoded;
    }

    public function createResponseEdit($result){

        $responseEncoded = "";

        if($result["errno"] == 0){
			if($result["affected_rows"] == 0){
				$responseEncoded = $this->createSimpleResponse("No se pudo editar registro alguno", 0, false, 201, $result["error_list"]);
			}else{
				$responseEncoded = $this->createSimpleResponse("Se edito ".$result["affected_rows"]." registro(s)", $result["affected_rows"] == 0 ? 0 : 1, $result["affected_rows"] == 0 ? false : true, 201, null);
			}
		}else{
			$responseEncoded = $this->createSimpleResponse($result["error"], 0, false, 500, $result["error_list"]);
		}        
        return $responseEncoded;
    }

    public function createResponseRegister_getId($result){

        if($result["errno"] == 0){
			if($result["affected_rows"] == 0){
				return $responseEncoded = $this->createResponse(null,"No se pudo registrar", 0, false, 201, $result["error_list"]);
			}else{
				return $responseEncoded = $this->createResponse($result["insert_id"],"Se guardo ".$result["affected_rows"]." registro(s)", $result["affected_rows"] == 0 ? 0 : 1, $result["affected_rows"] == 0 ? false : true, 201, null);
			}
		}else{
			return $responseEncoded = $this->createResponse(null, $result["error"], 0, false, 500, $result["error_list"]);
		}
    }

}

?>
