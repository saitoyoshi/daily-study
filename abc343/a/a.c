#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int a,b;
  scanf("%d %d",&a,&b);
  for (int i = 0; i <10;i++) {
	if (i != (a+b)) {
		printf("%d\n",i);
		return 0;
	}
  }
  return 0;
}
